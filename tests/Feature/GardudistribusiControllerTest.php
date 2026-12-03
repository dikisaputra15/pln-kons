<?php

namespace Tests\Feature;

use App\Models\Gardudistribusi;
use App\Models\Uid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GardudistribusiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_gardudistribusis(): void
    {
        $this->get(route('gardudistribusis.index'))->assertRedirectToRoute('login');
        $this->post(route('gardudistribusis.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_gardudistribusis_and_see_calculated_values(): void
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

        $penyulang = $trafogi->penyulang()->create([
            'nama_penyulang' => 'Penyulang 1',
            'jenis_penyulang' => 'SKTM',
            'kapasitas_ampere' => 1000,
            'beban_tertinggi_ampere' => 800,
            'beban_rata_ampere' => 600,
        ]);

        $data = [
            'id_penyulang' => $penyulang->id,
            'nama_gardu' => 'Gardu Cikokol',
            'jenis' => 'Portal RMU',
            'kapasitas_kva' => 100,
            'beban_terakhir' => 50,
            'kapasitas_phbtr' => 4,
            'phbtr_terpakai' => 2,
            'kapasitas_ampere' => 1,
            'hasil_beban_terakhir' => 1,
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('gardudistribusis.index'));
        $this->get(route('gardudistribusis.create'))->assertOk()->assertSeeText('Penyulang 1 (GI Cikokol / Trafo 1)')
            ->assertSeeTextInOrder(['Pilih Jenis Gardu', 'Cantol', 'Porta Konvensional', 'Portal RMU', 'Portal 4 Tiang', 'Kios', 'Beton Standard', 'Beton Custom']);
        $this->post(route('gardudistribusis.store'), $data)->assertRedirectToRoute('gardudistribusis.index');

        $gardu = $penyulang->garduDistribusi()->sole();
        $this->assertSame('151.93', $gardu->kapasitas_ampere);
        $this->assertSame('75.97', $gardu->hasil_beban_terakhir);
        $this->get(route('gardudistribusis.index'))->assertOk()->assertSeeTextInOrder([
            'GI Cikokol', 'Trafo 1', 'Penyulang 1', 'Gardu Cikokol', 'Portal RMU', '100', '151.93', '50', '75.97', '4', '2',
        ]);
        $this->get(route('gardudistribusis.edit', $gardu))->assertOk()
            ->assertSee('value="'.$penyulang->id.'" selected', false)
            ->assertSee('value="Portal RMU" selected', false);

        $this->put(route('gardudistribusis.update', $gardu), array_replace($data, [
            'nama_gardu' => 'Gardu Utama',
            'kapasitas_kva' => 200,
            'beban_terakhir' => 0,
        ]))->assertRedirectToRoute('gardudistribusis.index');

        $gardu->refresh();
        $this->assertSame('Gardu Utama', $gardu->nama_gardu);
        $this->assertSame('303.87', $gardu->kapasitas_ampere);
        $this->assertSame('0.00', $gardu->hasil_beban_terakhir);

        $this->delete(route('gardudistribusis.destroy', $gardu))->assertRedirectToRoute('gardudistribusis.index');
        $this->assertModelMissing($gardu);
    }

    public function test_invalid_gardu_distribusi_inputs_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('gardudistribusis.create'))->assertOk()->assertSee(route('penyulangs.create'));
        $this->post(route('gardudistribusis.store'), [
            'id_penyulang' => 999,
            'nama_gardu' => str_repeat('X', 256),
            'jenis' => 'Jenis di luar pilihan',
            'kapasitas_kva' => 700000,
            'beban_terakhir' => -1,
            'kapasitas_phbtr' => '1e999',
            'phbtr_terpakai' => 'abc',
        ])->assertSessionHasErrors([
            'id_penyulang' => 'Penyulang yang dipilih tidak ditemukan.',
            'nama_gardu', 'jenis' => 'Pilih jenis gardu yang tersedia.', 'kapasitas_kva', 'beban_terakhir', 'kapasitas_phbtr', 'phbtr_terpakai',
        ]);

        $this->assertDatabaseEmpty(Gardudistribusi::class);
    }
}
