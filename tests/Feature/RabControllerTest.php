<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Jenis;
use App\Models\Jenispekerjaan;
use App\Models\Jenispengadaan;
use App\Models\Kategori;
use App\Models\Listrab;
use App\Models\Pelaksana;
use App\Models\Rab;
use App\Models\Satuan;
use App\Models\Subjenispekerjaan;
use App\Models\Uid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RabControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_rab(): void
    {
        $this->get(route('rabs.index'))->assertRedirectToRoute('login');
        $this->post(route('rabs.store'))->assertRedirectToRoute('login');
    }

    public function test_prk_totals_use_approved_budget_contracts_and_work_orders(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->rabData();
        $list = Listrab::query()->findOrFail($data['id_list_rab']);
        Rab::query()->create([...$data, 'jumlah_harga' => 250]);
        $this->get(route('prks.index'))->assertOk()->assertSeeTextInOrder(['Rp 250,00', '—']);

        foreach ([
            ['Usulan Anggaran', 'Disetujui', 1000],
            ['Usulan Anggaran', 'Belum Disetujui', 5000],
            ['Kontrak / KR', 'Disetujui', 400],
            ['Kontrak', 'Disetujui', 100],
        ] as $index => [$jenis, $status, $harga]) {
            $other = $list->replicate(['nilai_total']);
            $other->fill(['jenis' => $jenis, 'status_anggaran' => $status, 'no_wo' => 'PRK-'.$index])->save();
            Rab::query()->create([...$data, 'id_list_rab' => $other->id, 'jumlah_harga' => $harga]);
        }

        $totals = ['Rp 1.000,00', 'Rp 500,00', '50,00%', 'Rp 250,00', '25,00%'];
        $this->get(route('prks.index'))->assertOk()->assertSeeTextInOrder($totals);
        $this->get(route('prks.edit', $data['id_prk']))->assertOk()->assertSeeTextInOrder($totals);

        $program = $list->program;
        $secondPrk = $program->prk()->create(['nama_prk' => 'PRK B']);
        $budget = Listrab::query()->where('jenis', 'Usulan Anggaran')->where('status_anggaran', 'Disetujui')->sole();
        Rab::query()->create([...$data, 'id_prk' => $secondPrk->id, 'id_list_rab' => $budget->id, 'jumlah_harga' => 3000]);
        Rab::query()->create([...$data, 'id_prk' => $secondPrk->id, 'jumlah_harga' => 750]);
        $programTotals = ['Rp 4.000,00', 'Rp 500,00', '12,50%', 'Rp 1.000,00', '25,00%'];
        $this->get(route('programs.index'))->assertOk()->assertSeeTextInOrder($programTotals);
        $this->get(route('programs.edit', $program))->assertOk()->assertSeeTextInOrder($programTotals);
    }

    public function test_contract_total_only_counts_contract_list_details(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->rabData();
        Rab::query()->create($data);
        Rab::query()->create([...$data, 'jumlah_harga' => 100]);
        $list = Listrab::query()->findOrFail($data['id_list_rab']);
        $this->get(route('kontraks.index'))->assertOk()->assertDontSeeText('2600.75');

        $this->get(route('khs.index'))->assertOk()->assertDontSeeText('Rp 2.600,75');
        $list->update(['jenis' => 'Kontrak / KR']);
        $this->get(route('khs.index'))->assertOk()->assertSeeText('Rp 2.600,75');
        $this->get(route('kontraks.index'))->assertOk()->assertSeeText('2600.75');
        $this->get(route('kontraks.edit', $data['id_kontrak']))->assertOk()->assertSee('value="2600.75"', false);
    }

    public function test_signed_in_users_can_manage_rab_and_view_related_data(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->rabData();

        $this->get(route('home'))->assertOk()->assertSee(route('rabs.index'));
        $this->get(route('rabs.create'))->assertOk()
            ->assertSeeText('Pelanggan A / WO 0001')
            ->assertSeeText('Kabel Tembaga')
            ->assertSeeText('HSA (Harga Satuan Analisa)')
            ->assertSeeText('HS (Harga Satuan Kontrak)')
            ->assertSee('data-hsa="Rp 1.234,50"', false)
            ->assertSee('data-hs="Rp 2.000,00"', false)
            ->assertDontSeeText('Unit A');
        $this->post(route('rabs.store'), $data)->assertRedirectToRoute('rabs.index');

        $rab = Rab::query()->sole();
        $this->assertDatabaseHas('rabs', $data);
        $this->get(route('rabs.index'))->assertOk()->assertSeeTextInOrder([
            'HSA', 'HS', 'Jumlah Harga',
            'Pelanggan A', '0001', 'Kabel Tembaga', 'Program A', 'PRK A', 'Kontrak A',
            'Rp 1.234,50', 'Rp 2.000,00',
        ]);
        $this->get(route('rabs.show', $rab))->assertOk()->assertSeeTextInOrder([
            'Pelanggan A', '0001', 'Kabel Tembaga', 'Jenis Material', 'Program A', 'PRK A',
            'KHS A', 'Kontrak A', 'Meter Persegi', '1234.50', '2000.00', 'Kategori Teknik',
            'Pemasangan Kabel', 'Kabel Tanah', 'Pengadaan Langsung', 'Unit Induk A', 'Unit A',
        ])->assertSeeText('Total Realisasi')->assertSeeText('Created At')->assertSeeText('Updated At');
        $this->get(route('rabs.edit', $rab))->assertOk()
            ->assertSee('selected>Kabel Tembaga</option>', false)
            ->assertSee('value="2500.75"', false);

        $this->put(route('rabs.update', $rab), [...$data, 'jumlah_harga' => '3000.25'])
            ->assertRedirectToRoute('rabs.index');
        $this->assertDatabaseHas('rabs', ['id' => $rab->id, 'jumlah_harga' => 3000.25]);

        $this->delete(route('rabs.destroy', $rab))->assertRedirectToRoute('rabs.index');
        $this->assertModelMissing($rab);
    }

    public function test_rab_validates_foreign_keys_and_numeric_values(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('rabs.create'))->post(route('rabs.store'), [
            'id_list_rab' => 9999,
            'id_item' => 9999,
            'id_prk' => 9999,
            'id_kontrak' => 9999,
            'volume_pagu_template' => 'bukan angka',
            'jumlah_harga' => '1e999',
        ])->assertRedirectToRoute('rabs.create')->assertSessionHasErrors([
            'id_list_rab', 'id_item', 'id_prk', 'id_kontrak',
            'volume_pagu_template', 'volume_pagu_satuan', 'jumlah_harga',
        ]);

        $this->assertDatabaseEmpty('rabs');
    }

    /** @return array<string, int|string> */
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

        $listRab = Listrab::query()->create([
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
        ]);
        $prk = $program->prk()->create(['nama_prk' => 'PRK A', 'pagu' => 5000]);
        $kategori = Kategori::query()->create(['kategori' => 'Kategori Teknik']);
        $jenisPekerjaan = Jenispekerjaan::query()->create([
            'id_kategori' => $kategori->id,
            'jenis_pekerjaan' => 'Pemasangan Kabel',
        ]);
        $subjenis = Subjenispekerjaan::query()->create([
            'id_jenis_pekerjaan' => $jenisPekerjaan->id,
            'subjenis_pekerjaan' => 'Kabel Tanah',
        ]);
        $item = Item::query()->create([
            'uraian_item' => 'Kabel Tembaga',
            'id_jenis' => Jenis::query()->create(['nama_jenis' => 'Jenis Material'])->id,
            'id_satuan' => Satuan::query()->create(['nama_satuan' => 'Meter Persegi'])->id,
            'id_jenis_pekerjaan' => $jenisPekerjaan->id,
            'id_sub_jenis_pekerjaan' => $subjenis->id,
            'id_jenis_pengadaan' => Jenispengadaan::query()->create(['jenis_pengadaan' => 'Pengadaan Langsung'])->id,
            'id_unit' => $unit->id,
            'id_khs' => $khs->id,
            'harga_satuan_analisa' => '1234.50',
            'harga_satuan_kontrak' => '2000.00',
        ]);

        return [
            'id_list_rab' => $listRab->id,
            'id_item' => $item->id,
            'id_prk' => $prk->id,
            'id_kontrak' => $kontrak->id,
            'volume_pagu_template' => '1.25',
            'volume_pagu_satuan' => '2.25',
            'volume_khs_template' => '3.25',
            'volume_khs_satuan' => '4.25',
            'total_volume_khs' => '7.50',
            'volume_kontrak_template' => '5.25',
            'volume_kontrak_satuan' => '6.25',
            'total_volume_kontrak' => '11.50',
            'volume_wo_template' => '7.25',
            'volume_wo_satuan' => '8.25',
            'total_volume_wo' => '15.50',
            'volume_realisasi_template' => '9.25',
            'volume_realisasi_satuan' => '10.25',
            'total_realisasi' => '19.50',
            'jumlah_harga' => '2500.75',
        ];
    }
}
