<?php

namespace Tests\Feature;

use App\Models\Penyulang;
use App\Models\Uid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenyulangControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_penyulangs(): void
    {
        $this->get(route('penyulangs.index'))->assertRedirectToRoute('login');
        $this->post(route('penyulangs.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_penyulangs_and_see_calculated_values(): void
    {
        $this->actingAs(User::factory()->create());
        $uid = Uid::query()->create(['kode_unit_induk' => 'UID01', 'nama_unit_induk' => 'Unit Induk Banten']);
        $unit = $uid->unit()->create(['kode_unit' => 'U01', 'nama_unit' => 'Unit Tangerang']);
        $gi = $unit->gi()->create(['nama_gi' => 'GI Cikokol']);

        $trafogi = $gi->trafogi()->create([
            'nama_trafo_gi' => 'Trafo 1',
            'kapasitas_ampere' => 1000,
            'beban_tertinggi_ampere' => 800,
            'beban_rata_ampere' => 600,
        ]);

        $data = [
            'id_gi' => $gi->id,
            'id_trafo_gi' => $trafogi->id,
            'nama_penyulang' => 'Penyulang 1',
            'jenis_penyulang' => 'SKTM',
            'kapasitas_ampere' => 1000.5,
            'beban_tertinggi_ampere' => 800,
            'beban_rata_ampere' => 600,
            'kapasitas_mva' => 1,
            'hasil_beban_tertinggi_ampere' => 1,
            'hasil_beban_rata_ampere' => 1,
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('penyulangs.index'));
        $this->get(route('penyulangs.create'))->assertOk()->assertSeeTextInOrder(['Nama GI', 'GI Cikokol', 'Pilih Trafo GI', 'Trafo 1'])
            ->assertSeeTextInOrder(['Pilih Jenis Penyulang', 'SUTM', 'SKTM', 'SKUTM', 'Campuran']);
        $otherGi = $unit->gi()->create(['nama_gi' => 'GI Banten']);
        $this->post(route('penyulangs.store'), [...$data, 'id_gi' => $otherGi->id])
            ->assertSessionHasErrors('id_trafo_gi');

        $this->post(route('penyulangs.store'), $data)->assertRedirectToRoute('penyulangs.index');

        $penyulang = $trafogi->penyulang()->sole();
        $this->assertSame('34.66', $penyulang->kapasitas_mva);
        $this->assertSame('27.71', $penyulang->hasil_beban_tertinggi_ampere);
        $this->assertSame('20.78', $penyulang->hasil_beban_rata_ampere);
        $this->get(route('penyulangs.index'))->assertOk()->assertSeeTextInOrder([
            'Penyulang 1', 'GI Cikokol', 'Trafo 1', 'SKTM', '1000.5', '34.66', '800', '27.71', '600', '20.78',
        ]);
        $this->get(route('penyulangs.edit', $penyulang))->assertOk()->assertSee('value="'.$trafogi->id.'" selected', false)
            ->assertSee('value="SKTM" selected', false);

        $this->put(route('penyulangs.update', $penyulang), array_replace($data, [
            'nama_penyulang' => 'Penyulang Utama',
            'jenis_penyulang' => 'SUTM',
            'kapasitas_ampere' => 2000,
            'beban_tertinggi_ampere' => 1000,
            'beban_rata_ampere' => 0,
        ]))->assertRedirectToRoute('penyulangs.index');

        $penyulang->refresh();
        $this->assertSame('Penyulang Utama', $penyulang->nama_penyulang);
        $this->assertSame('SUTM', $penyulang->jenis_penyulang);
        $this->assertSame('69.28', $penyulang->kapasitas_mva);
        $this->assertSame('34.64', $penyulang->hasil_beban_tertinggi_ampere);
        $this->assertSame('0.00', $penyulang->hasil_beban_rata_ampere);

        $this->delete(route('penyulangs.destroy', $penyulang))->assertRedirectToRoute('penyulangs.index');
        $this->assertModelMissing($penyulang);
    }

    public function test_invalid_penyulang_inputs_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('penyulangs.create'))->assertOk()->assertSee(route('trafogis.create'));
        $this->post(route('penyulangs.store'), [
            'id_trafo_gi' => 999,
            'nama_penyulang' => str_repeat('X', 256),
            'jenis_penyulang' => 'Kabel',
            'kapasitas_ampere' => 29000000,
            'beban_tertinggi_ampere' => -1,
            'beban_rata_ampere' => 'abc',
        ])->assertSessionHasErrors([
            'id_gi', 'id_trafo_gi', 'nama_penyulang', 'jenis_penyulang' => 'Pilih jenis penyulang yang tersedia.', 'kapasitas_ampere', 'beban_tertinggi_ampere', 'beban_rata_ampere',
        ]);

        $this->assertDatabaseEmpty(Penyulang::class);
    }
}
