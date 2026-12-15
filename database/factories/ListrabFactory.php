<?php

namespace Database\Factories;

use App\Models\Listrab;
use App\Models\Pelaksana;
use App\Models\Uid;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listrab>
 */
class ListrabFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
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
