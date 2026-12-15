<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Jenis;
use App\Models\Jenispekerjaan;
use App\Models\Jenispengadaan;
use App\Models\Kategori;
use App\Models\Khs;
use App\Models\Pelaksana;
use App\Models\Satuan;
use App\Models\Stokmaterial;
use App\Models\Subjenispekerjaan;
use App\Models\Uid;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StokmaterialControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_stokmaterials(): void
    {
        $this->get(route('stokmaterials.index'))->assertRedirectToRoute('login');
        $this->post(route('stokmaterials.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_stokmaterials_and_see_the_unit(): void
    {
        $this->actingAs(User::factory()->create());
        $satuan = Satuan::query()->create(['nama_satuan' => 'Batang']);
        $this->createItems($satuan);
        $data = [
            'id_satuan' => $satuan->id,
            'nama_material' => 'Tiang Beton',
            'stok_sap' => '12',
            'stok_fisik' => '8',
            'kebutuhan_jangka_panjang' => '20 batang',
            'kebutuhan_jangka_pendek' => '4 batang',
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('stokmaterials.index'));
        $this->get(route('stokmaterials.create'))->assertOk()->assertSeeText('Batang')
            ->assertSee('<select id="nama_material"', false)
            ->assertSeeText('Tiang Beton')
            ->assertDontSeeText('Pasang Tiang');
        $this->post(route('stokmaterials.store'), [...$data, 'nama_material' => 'Pasang Tiang'])
            ->assertSessionHasErrors('nama_material');
        $this->post(route('stokmaterials.store'), $data)->assertRedirectToRoute('stokmaterials.index');

        $stokmaterial = Stokmaterial::query()->sole();
        $this->assertDatabaseHas('stokmaterials', $data);
        $this->get(route('stokmaterials.index'))->assertOk()->assertSeeTextInOrder([
            'Tiang Beton', 'Batang', '12', '8', '20 batang', '4 batang',
        ]);
        $this->get(route('stokmaterials.edit', $stokmaterial))->assertOk()->assertSee('value="Tiang Beton" selected', false)->assertSee('value="20 batang"', false);

        $this->put(route('stokmaterials.update', $stokmaterial), [
            ...$data,
            'stok_fisik' => '10',
            'kebutuhan_jangka_pendek' => '',
        ])->assertRedirectToRoute('stokmaterials.index');

        $this->assertDatabaseHas('stokmaterials', [
            'id' => $stokmaterial->id,
            'stok_fisik' => '10',
            'kebutuhan_jangka_pendek' => null,
        ]);

        $this->delete(route('stokmaterials.destroy', $stokmaterial))->assertRedirectToRoute('stokmaterials.index');
        $this->assertModelMissing($stokmaterial);
    }

    public function test_stokmaterials_validate_the_unit_and_text_fields(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('stokmaterials.create'))->post(route('stokmaterials.store'), [
            'id_satuan' => 9999,
            'nama_material' => '',
            'stok_sap' => ['12'],
            'kebutuhan_jangka_panjang' => str_repeat('a', 256),
        ])->assertRedirectToRoute('stokmaterials.create')
            ->assertSessionHasErrors(['id_satuan', 'nama_material', 'stok_sap', 'kebutuhan_jangka_panjang']);

        $this->assertDatabaseEmpty('stokmaterials');
    }

    private function createItems(Satuan $satuan): void
    {
        $kategori = Kategori::query()->create(['kategori' => 'Kategori Teknik']);
        $jenisPekerjaan = Jenispekerjaan::query()->create([
            'id_kategori' => $kategori->id,
            'jenis_pekerjaan' => 'Pemasangan Kabel',
        ]);
        $subjenis = Subjenispekerjaan::query()->create([
            'id_jenis_pekerjaan' => $jenisPekerjaan->id,
            'subjenis_pekerjaan' => 'Kabel Tanah',
        ]);
        $unitInduk = Uid::query()->create(['kode_unit_induk' => 'JKT', 'nama_unit_induk' => 'UID Jakarta']);
        $unit = Unit::query()->create(['id_unit_induk' => $unitInduk->id, 'kode_unit' => 'MTG', 'nama_unit' => 'Unit Menteng']);
        $pelaksana = Pelaksana::query()->create(['nama_pelaksana' => 'Pelaksana Jaringan']);
        $khs = Khs::query()->create([
            'id_pelaksana' => $pelaksana->id,
            'nama_khs' => 'KHS Jaringan',
            'pagu_khs' => 100000,
            'total_nilai_kontrak' => 0,
        ]);

        $fields = [
            'id_satuan' => $satuan->id,
            'id_jenis_pekerjaan' => $jenisPekerjaan->id,
            'id_sub_jenis_pekerjaan' => $subjenis->id,
            'id_jenis_pengadaan' => Jenispengadaan::query()->create(['jenis_pengadaan' => 'Pengadaan Langsung'])->id,
            'id_unit' => $unit->id,
            'id_khs' => $khs->id,
            'harga_satuan_analisa' => '1234.50',
            'harga_satuan_kontrak' => '2000.00',
        ];

        foreach (['Material' => 'Tiang Beton', 'Jasa' => 'Pasang Tiang'] as $jenis => $name) {
            Item::query()->create([
                ...$fields,
                'id_jenis' => Jenis::query()->create(['nama_jenis' => $jenis])->id,
                'uraian_item' => $name,
            ]);
        }
    }
}
