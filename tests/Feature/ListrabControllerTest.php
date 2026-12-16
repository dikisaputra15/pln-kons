<?php

namespace Tests\Feature;

use App\Models\Listrab;
use App\Models\Pelaksana;
use App\Models\Uid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ListrabControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_list_rab(): void
    {
        $this->get(route('listrabs.index'))->assertRedirectToRoute('login');
        $this->post(route('listrabs.store'))->assertRedirectToRoute('login');
        $this->get(route('listrabs.pdf', [1, 'pdf_sld']))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_rab_and_its_attachments(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $data = $this->rabData();

        $this->get(route('home'))->assertOk()->assertSee(route('listrabs.index'));
        $this->get(route('listrabs.create'))->assertOk()->assertSeeText('PDR / Multiguna')
            ->assertSeeTextInOrder(['Nilai MDU', 'Nilai NMDU', 'Nilai Jasa', 'Nilai Total']);

        $this->post(route('listrabs.store'), [
            ...$data,
            'pdf_sld' => UploadedFile::fake()->create('sld.pdf', 20, 'application/pdf'),
        ])->assertRedirectToRoute('listrabs.index');

        $listrab = Listrab::query()->sole();
        $this->assertDatabaseHas('listrabs', $data);
        $originalPath = $listrab->pdf_sld;
        Storage::disk('local')->assertExists($originalPath);

        $names = ['Unit Induk A', 'Unit A', 'Kontrak A', 'KHS A', 'Program A', 'GI A', 'Trafo A', 'Penyulang A'];
        $this->get(route('listrabs.index'))->assertOk()->assertSeeTextInOrder($names)
            ->assertSeeTextInOrder(['Rp 1.000,50', 'Rp 2.000,00', 'Rp 300,25', 'Rp 3.300,75']);
        $this->get(route('listrabs.show', $listrab))->assertOk()
            ->assertSeeTextInOrder($names)
            ->assertSeeText('Rp 3.300,75')
            ->assertSeeText('Alamat uji')
            ->assertSeeText('2026-12-01')
            ->assertSee(route('listrabs.pdf', [$listrab, 'pdf_sld']));
        $this->get(route('listrabs.edit', $listrab))->assertOk()->assertSee('value="Pasang Baru" selected', false);
        $this->get(route('listrabs.pdf', [$listrab, 'pdf_sld']))->assertDownload('pdf_sld.pdf');
        $this->get(route('listrabs.pdf', [$listrab, 'alamat']))->assertNotFound();

        $this->put(route('listrabs.update', $listrab), [
            ...$data,
            'status' => 'Survey',
            'nilai_jasa' => 400,
            'nilai_total' => 1,
        ])->assertRedirectToRoute('listrabs.index');
        $this->assertDatabaseHas('listrabs', ['id' => $listrab->id, 'status' => 'Survey', 'nilai_total' => 3400.50, 'pdf_sld' => $originalPath]);

        $this->put(route('listrabs.update', $listrab), [
            ...$data,
            'status' => 'Selesai',
            'pdf_sld' => UploadedFile::fake()->create('sld-baru.pdf', 20, 'application/pdf'),
        ])->assertRedirectToRoute('listrabs.index');

        $replacementPath = $listrab->refresh()->pdf_sld;
        $this->assertDatabaseHas('listrabs', ['id' => $listrab->id, 'status' => 'Selesai']);
        Storage::disk('local')->assertMissing($originalPath);
        Storage::disk('local')->assertExists($replacementPath);

        $this->delete(route('listrabs.destroy', $listrab))->assertRedirectToRoute('listrabs.index');
        $this->assertModelMissing($listrab);
        Storage::disk('local')->assertMissing($replacementPath);
    }

    public function test_invalid_options_foreign_key_and_attachment_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('listrabs.create'))->post(route('listrabs.store'), [
            ...$this->rabData(),
            'id_unit' => 9999,
            'jenis_permohonan' => 'Lainnya',
            'status' => 'Lainnya',
            'jenis' => 'Lainnya',
            'status_anggaran' => 'Lainnya',
            'tgl_survey' => '2026-02-30',
            'pdf_sld' => UploadedFile::fake()->create('sld.txt', 20, 'text/plain'),
        ])->assertRedirectToRoute('listrabs.create')
            ->assertSessionHasErrors(['id_unit', 'jenis_permohonan', 'status', 'jenis', 'status_anggaran', 'tgl_survey', 'pdf_sld']);

        $this->assertDatabaseEmpty('listrabs');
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
            'nilai_mdu' => 1000.50,
            'nilai_nmdu' => 2000,
            'nilai_jasa' => 300.25,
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
