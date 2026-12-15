<?php

namespace Tests\Feature;

use App\Models\Keluarmasukmaterial;
use App\Models\Kontrakmaterial;
use App\Models\Pelaksana;
use App\Models\Satuan;
use App\Models\Stokmaterial;
use App\Models\User;
use Database\Factories\ListrabFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeluarmasukmaterialControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_keluarmasukmaterials(): void
    {
        $this->get(route('keluarmasukmaterials.index'))->assertRedirectToRoute('login');
        $this->post(route('keluarmasukmaterials.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_keluarmasukmaterials_from_the_report_menu(): void
    {
        $this->actingAs(User::factory()->create());
        $satuan = Satuan::query()->create(['nama_satuan' => 'Meter']);
        $material = Stokmaterial::query()->create(['nama_material' => 'Kabel NYY', 'id_satuan' => $satuan->id]);
        $pelaksana = Pelaksana::query()->create(['nama_pelaksana' => 'PT Pelaksana']);
        $kontrakmaterial = Kontrakmaterial::query()->create([
            'id_material' => $material->id,
            'id_pelaksana' => $pelaksana->id,
            'id_satuan' => Satuan::query()->create(['nama_satuan' => 'Roll'])->id,
            'volume' => 100,
            'tgl_aktif' => '2026-01-05',
            'tgl_berakhir' => '2026-01-31',
        ]);
        $listrab = ListrabFactory::new()->create();
        $data = [
            'id_kontrak_material' => $kontrakmaterial->id,
            'id_list_rab' => $listrab->id,
            'volume' => '12.5',
            'jenis' => 'Reservasi',
            'tgl_keluar_masuk' => '2026-01-15',
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('keluarmasukmaterials.index'));
        $this->get(route('keluarmasukmaterials.create'))->assertOk()
            ->assertSeeText('Kabel NYY')
            ->assertSeeText('WO-01')
            ->assertSee('Meter')
            ->assertSeeTextInOrder(['PO', 'Return', 'STO', 'Reservasi']);

        $this->post(route('keluarmasukmaterials.store'), $data)->assertRedirectToRoute('keluarmasukmaterials.index');
        $this->assertDatabaseHas('keluarmasukmaterials', [...$data, 'id_satuan' => $satuan->id, 'keluar_masuk' => 'keluar']);
        $keluarmasukmaterial = Keluarmasukmaterial::query()->sole();

        $this->get(route('keluarmasukmaterials.index'))->assertOk()->assertSeeTextInOrder([
            'Kabel NYY', 'WO-01', 'Meter', '12.5', 'Reservasi', 'keluar', '2026-01-15',
        ]);
        $this->get(route('keluarmasukmaterials.edit', $keluarmasukmaterial))
            ->assertOk()
            ->assertSee('value="Reservasi" selected', false)
            ->assertSee('id="keluar_masuk" readonly', false);

        foreach (['Return' => 'masuk', 'STO' => 'keluar', 'PO' => 'masuk'] as $jenis => $direction) {
            $this->put(route('keluarmasukmaterials.update', $keluarmasukmaterial), [
                ...$data,
                'volume' => '15.25',
                'jenis' => $jenis,
                'id_satuan' => $kontrakmaterial->id_satuan,
                'keluar_masuk' => $direction === 'masuk' ? 'keluar' : 'masuk',
            ])->assertRedirectToRoute('keluarmasukmaterials.index');

            $this->assertDatabaseHas('keluarmasukmaterials', [
                'id' => $keluarmasukmaterial->id,
                'volume' => '15.25',
                'jenis' => $jenis,
                'id_satuan' => $satuan->id,
                'keluar_masuk' => $direction,
            ]);
        }

        foreach (['PO' => '2026-01-22', 'Return' => '2026-01-10'] as $jenis => $date) {
            $this->post(route('keluarmasukmaterials.store'), [
                ...$data, 'jenis' => $jenis, 'tgl_keluar_masuk' => $date,
            ])->assertRedirectToRoute('keluarmasukmaterials.index');
        }

        $this->get(route('kontrakmaterials.index'))->assertOk()->assertSeeText('2026-01-10');
        $this->get(route('kontrakmaterials.edit', $kontrakmaterial))->assertOk()->assertSee('value="2026-01-10"', false);

        $keluarmasukmaterial = $kontrakmaterial->keluarMasukMaterial()->where('jenis', 'Return')->sole();
        $this->delete(route('keluarmasukmaterials.destroy', $keluarmasukmaterial))->assertRedirectToRoute('keluarmasukmaterials.index');
        $this->assertModelMissing($keluarmasukmaterial);
        $this->get(route('kontrakmaterials.index'))->assertOk()->assertSeeText('2026-01-22');
    }

    public function test_invalid_options_relations_volume_and_date_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('keluarmasukmaterials.create'))->post(route('keluarmasukmaterials.store'), [
            'id_kontrak_material' => 9999,
            'id_list_rab' => 9999,
            'id_satuan' => 9999,
            'volume' => '-0.5',
            'jenis' => 'Lainnya',
            'keluar_masuk' => 'dipindah',
            'tgl_keluar_masuk' => '2026-02-30',
        ])->assertRedirectToRoute('keluarmasukmaterials.create')
            ->assertSessionHasErrors([
                'id_kontrak_material',
                'id_list_rab',
                'volume',
                'jenis' => 'Pilihan Jenis tidak valid.',
                'tgl_keluar_masuk',
            ]);

        $this->assertDatabaseEmpty('keluarmasukmaterials');
    }
}
