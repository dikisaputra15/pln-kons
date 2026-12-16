<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listrab extends Model
{
    public const COST_FIELDS = [
        'nilai_mdu' => 'Nilai MDU',
        'nilai_nmdu' => 'Nilai NMDU',
        'nilai_jasa' => 'Nilai Jasa',
    ];

    public const COST_COLUMNS = [...self::COST_FIELDS, 'nilai_total' => 'Nilai Total'];

    public const OPTIONS = [
        'jenis_permohonan' => ['Pasang Baru', 'Perubahan Daya', 'Turun Daya', 'Berhenti Berlangganan', 'Cuti Daya', 'PDR / Multiguna', 'Migrasi'],
        'status' => ['Verifikasi / Probing', 'Survey', 'Proses REKSIS', 'Verifikasi Pemasaran', 'Pembuatan WO', 'Pemesanan Material', 'Proses Penyambungan', 'Penyalaan', 'Selesai'],
        'jenis' => ['WO', 'Usulan Anggaran', 'KHS', 'Kontrak / KR'],
        'status_anggaran' => ['Disetujui', 'Belum Disetujui'],
    ];

    public const PDF_FIELDS = [
        'pdf_gambar_denah',
        'pdf_sld',
        'pdf_dokumentasi',
        'pdf_hasil_kurban',
        'pdf_inspeksi_gardu',
        'pdf_nodin_sar',
        'pdf_surat_plg',
    ];

    protected $fillable = [
        'id_unit',
        'id_kontrak',
        'id_khs',
        'id_program',
        'id_penyulang',
        'id_pelanggan',
        'id_wo',
        'nama_pelanggan',
        'alamat',
        'jumlah',
        'delta_daya',
        'nilai_mdu',
        'nilai_nmdu',
        'nilai_jasa',
        'jenis_permohonan',
        'nomor_pic',
        'peruntukan',
        'status',
        'jenis',
        'status_anggaran',
        'tgl_permohonan',
        'tgl_nodin_sar',
        'tgl_survey',
        'tgl_reksis',
        'tgl_wo',
        'tgl_penyalaan',
        'no_nodin_sar',
        'no_wo',
        'no_kontrak',
        'npv',
        'irr',
        'pbp',
        'bcr',
        ...self::PDF_FIELDS,
    ];

    public static function isManagedPdf(?string $path): bool
    {
        return $path !== null && preg_match('~^listrabs/[a-zA-Z0-9]{40}\.pdf$~D', $path) === 1;
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'id_unit');
    }

    public function kontrak(): BelongsTo
    {
        return $this->belongsTo(Kontrak::class, 'id_kontrak');
    }

    public function khs(): BelongsTo
    {
        return $this->belongsTo(Khs::class, 'id_khs');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program');
    }

    public function penyulang(): BelongsTo
    {
        return $this->belongsTo(Penyulang::class, 'id_penyulang');
    }

    public function rab(): HasMany
    {
        return $this->hasMany(Rab::class, 'id_list_rab');
    }

    public function keluarMasukMaterial(): HasMany
    {
        return $this->hasMany(Keluarmasukmaterial::class, 'id_list_rab');
    }
}
