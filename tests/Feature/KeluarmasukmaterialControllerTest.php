<?php

namespace Tests\Feature;

use App\Models\Keluarmasukmaterial;
use App\Models\Kontrakmaterial;
use App\Models\Listrab;
use App\Models\Pelaksana;
use App\Models\Satuan;
use App\Models\Stokmaterial;
use App\Models\Uid;
use App\Models\User;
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
            'id_satuan' => $satuan->id,
            'volume' => 100,
            'tgl_aktif' => '2026-01-05',
            'tgl_berakhir' => '2026-01-31',
            'tgl_terkirim' => '2026-01-15',
        ]);
        $listrab = Listrab::query()->create($this->rabData());
        $data = [
            'id_kontrak_material' => $kontrakmaterial->id,
            'id_list_rab' => $listrab->id,
            'id_satuan' => $satuan->id,
            'volume' => '12.5',
            'jenis' => 'Reservasi',
            'keluar_masuk' => 'keluar',
            'tgl_keluar_masuk' => '2026-01-15',
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('keluarmasukmaterials.index'));
        $this->get(route('keluarmasukmaterials.create'))->assertOk()
            ->assertSeeText('Kabel NYY')
            ->assertSeeText('WO-01')
            ->assertSeeText('Meter')
            ->assertSeeTextInOrder(['PR', 'Return', 'STO', 'Reservasi', 'keluar', 'masuk']);

        $this->post(route('keluarmasukmaterials.store'), $data)->assertRedirectToRoute('keluarmasukmaterials.index');
        $this->assertDatabaseHas('keluarmasukmaterials', $data);
        $keluarmasukmaterial = Keluarmasukmaterial::query()->sole();

        $this->get(route('keluarmasukmaterials.index'))->assertOk()->assertSeeTextInOrder([
            'Kabel NYY', 'WO-01', 'Meter', '12.5', 'Reservasi', 'keluar', '2026-01-15',
        ]);
        $this->get(route('keluarmasukmaterials.edit', $keluarmasukmaterial))
            ->assertOk()
            ->assertSee('value="Reservasi" selected', false)
            ->assertSee('value="keluar" selected', false);

        $changes = ['volume' => '15.25', 'keluar_masuk' => 'masuk', 'jenis' => 'Return'];
        $this->put(route('keluarmasukmaterials.update', $keluarmasukmaterial), [...$data, ...$changes])
            ->assertRedirectToRoute('keluarmasukmaterials.index');
        $this->assertDatabaseHas('keluarmasukmaterials', ['id' => $keluarmasukmaterial->id, ...$changes]);

        $this->delete(route('keluarmasukmaterials.destroy', $keluarmasukmaterial))->assertRedirectToRoute('keluarmasukmaterials.index');
        $this->assertModelMissing($keluarmasukmaterial);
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
                'id_satuan',
                'volume',
                'jenis' => 'Pilihan Jenis tidak valid.',
                'keluar_masuk' => 'Pilihan Keluar/Masuk tidak valid.',
                'tgl_keluar_masuk',
            ]);

        $this->assertDatabaseEmpty('keluarmasukmaterials');
    }

    private function rabData(): array
    {
        $uid = Uid::query()->create(['kode_unit_induk' => 'UID-A', 'nama_unit_induk' => 'Unit Induk A']);
        $unit = $uid->unit()->create(['kode_unit' => 'U-A', 'nama_unit' => 'Unit A']);
        $program = $unit->program()->create(['nama_program' => 'Program A', 'pagu' => 10000]);
        $gi = $unit->gi()->create(['nama_gi' => 'GI A']);
        $load = ['kapasitas_ampere' => 100, 'beban_tertinggi_ampere' => 80, 'beban_rata_ampere' => 60];
        $trafo = $gi->trafogi()->create(['nama_trafo_gi' => 'Trafo A', ...$load]);
        $penyulang = $trafo->penyulang()->create(['nama_penyulang' => 'Penyulang A', 'jenis_penyulang' => 'SKTM', ...$load]);
        $pelaksana = Pelaksana::query()->create(['nama_pelaksana' => 'Pelaksana A']);
        $khs = $pelaksana->khs()->create(['nama_khs' => 'KHS A', 'pagu_khs' => 10000, 'total_nilai_kontrak' => 0]);
        $kontrak = $khs->kontrak()->create(['uraian_kontrak' => 'Kontrak A', 'jenis_kontrak' => 'KHS', 'nilai_kontrak' => 1000]);

        return [
            'id_unit' => $unit->id,
            'id_program' => $program->id,
            'id_penyulang' => $penyulang->id,
            'id_khs' => $khs->id,
            'id_kontrak' => $kontrak->id,
            'id_pelanggan' => '00123',
            'id_wo' => '0001',
            'nama_pelanggan' => 'Pelanggan A',
            'alamat' => 'Alamat uji',
            'nomor_pic' => '0812345',
            'peruntukan' => 'Rumah',
            'jumlah' => 1,
            'delta_daya' => 900.5,
            'jenis_permohonan' => 'Pasang Baru',
            'status' => 'Verifikasi / Probing',
            'jenis' => 'WO',
            'status_anggaran' => 'Belum Disetujui',
            'tgl_permohonan' => '2026-12-01',
            'tgl_nodin_sar' => '2026-12-02',
            'tgl_survey' => '2026-12-03',
            'tgl_reksis' => '2026-12-04',
            'tgl_wo' => '2026-12-05',
            'tgl_penyalaan' => '2026-12-06',
            'no_nodin_sar' => 'SAR-01',
            'no_wo' => 'WO-01',
            'no_kontrak' => 'K-01',
            'npv' => 1000.5,
            'irr' => 10,
            'pbp' => 3.5,
            'bcr' => 1.5,
        ];
    }
}
