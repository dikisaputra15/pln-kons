<?php

namespace Tests\Feature;

use App\Models\Kontrakmaterial;
use App\Models\Pelaksana;
use App\Models\Satuan;
use App\Models\Stokmaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KontrakmaterialControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_kontrakmaterials(): void
    {
        $this->get(route('kontrakmaterials.index'))->assertRedirectToRoute('login');
        $this->post(route('kontrakmaterials.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_kontrakmaterials_from_the_report_menu(): void
    {
        $this->actingAs(User::factory()->create());
        $satuan = Satuan::query()->create(['nama_satuan' => 'Meter']);
        $material = Stokmaterial::query()->create(['nama_material' => 'Kabel NYY', 'id_satuan' => $satuan->id]);
        $pelaksana = Pelaksana::query()->create(['nama_pelaksana' => 'PT Pelaksana']);
        $data = [
            'id_material' => $material->id,
            'id_pelaksana' => $pelaksana->id,
            'id_satuan' => $satuan->id,
            'volume' => '12.5',
            'tgl_aktif' => '2026-01-05',
            'tgl_berakhir' => '2026-01-31',
            'tgl_terkirim' => '2026-01-15',
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('kontrakmaterials.index'));
        $this->get(route('kontrakmaterials.create'))->assertOk()->assertSeeText('Kabel NYY');

        $this->post(route('kontrakmaterials.store'), $data)->assertRedirectToRoute('kontrakmaterials.index');
        $this->assertDatabaseHas('kontrakmaterials', $data);
        $kontrakmaterial = Kontrakmaterial::query()->sole();

        $this->get(route('kontrakmaterials.index'))->assertOk()->assertSeeTextInOrder([
            'Kabel NYY', 'PT Pelaksana', 'Meter', '12.5', '2026-01-05', '2026-01-31', '2026-01-15',
        ]);
        $this->get(route('kontrakmaterials.edit', $kontrakmaterial))
            ->assertOk()
            ->assertSee('value="2026-01-15"', false);

        $changes = ['volume' => '15.25', 'tgl_terkirim' => '2026-01-16'];
        $this->put(route('kontrakmaterials.update', $kontrakmaterial), [...$data, ...$changes])
            ->assertRedirectToRoute('kontrakmaterials.index');
        $this->assertDatabaseHas('kontrakmaterials', ['id' => $kontrakmaterial->id, ...$changes]);

        $this->delete(route('kontrakmaterials.destroy', $kontrakmaterial))->assertRedirectToRoute('kontrakmaterials.index');
        $this->assertModelMissing($kontrakmaterial);
    }

    public function test_invalid_relations_volume_and_dates_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('kontrakmaterials.create'))->post(route('kontrakmaterials.store'), [
            'id_material' => 9999,
            'id_pelaksana' => 9999,
            'id_satuan' => 9999,
            'volume' => '-0.5',
            'tgl_aktif' => '2026-01-05',
            'tgl_berakhir' => '2026-01-04',
            'tgl_terkirim' => '2026-02-30',
        ])->assertRedirectToRoute('kontrakmaterials.create')
            ->assertSessionHasErrors([
                'id_material',
                'id_pelaksana',
                'id_satuan',
                'volume',
                'tgl_berakhir' => 'Tanggal Berakhir harus sama dengan atau setelah Tanggal Aktif.',
                'tgl_terkirim',
            ]);

        $this->assertDatabaseEmpty('kontrakmaterials');
    }
}
