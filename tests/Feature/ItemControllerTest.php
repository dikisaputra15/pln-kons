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
use App\Models\Subjenispekerjaan;
use App\Models\Uid;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_items(): void
    {
        $this->get(route('items.index'))->assertRedirectToRoute('login');
        $this->post(route('items.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_items_and_see_related_names(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->itemData();

        $this->get(route('home'))->assertOk()->assertSee(route('items.index'));
        $this->get(route('items.create'))->assertOk()->assertSee('name="id_jenis"', false);
        $this->post(route('items.store'), $data)->assertRedirectToRoute('items.index');

        $item = Item::query()->sole();
        $this->get(route('items.index'))->assertOk()->assertSeeTextInOrder([
            'Jenis Material', 'Meter Persegi', 'Kategori Teknik', 'Pemasangan Kabel', 'Kabel Tanah',
            'Pengadaan Langsung', 'UID Jakarta', 'Unit Menteng', 'KHS Jaringan', '1.234,50', '2.000,00',
        ]);
        $this->get(route('items.edit', $item))->assertOk()->assertSee('value="1234.50"', false);

        $data['harga_satuan_kontrak'] = '2500.25';
        $this->put(route('items.update', $item), $data)->assertRedirectToRoute('items.index');
        $this->assertSame('2500.25', $item->refresh()->harga_satuan_kontrak);

        $this->delete(route('items.destroy', $item))->assertRedirectToRoute('items.index');
        $this->assertModelMissing($item);
    }

    public function test_items_reject_mismatched_work_types_and_prices_outside_the_column_format(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->itemData();
        $otherWorkType = Jenispekerjaan::query()->create([
            'id_kategori' => Jenispekerjaan::query()->sole()->id_kategori,
            'jenis_pekerjaan' => 'Pemeliharaan',
        ]);

        $this->post(route('items.store'), array_replace($data, [
            'id_jenis_pekerjaan' => $otherWorkType->id,
            'harga_satuan_analisa' => '1000000',
            'harga_satuan_kontrak' => '12.345',
        ]))->assertSessionHasErrors(['id_sub_jenis_pekerjaan', 'harga_satuan_analisa', 'harga_satuan_kontrak']);
        $this->assertDatabaseEmpty(Item::class);
    }

    /** @return array<string, int|string> */
    private function itemData(): array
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

        return [
            'id_jenis' => Jenis::query()->create(['nama_jenis' => 'Jenis Material'])->id,
            'id_satuan' => Satuan::query()->create(['nama_satuan' => 'Meter Persegi'])->id,
            'id_jenis_pekerjaan' => $jenisPekerjaan->id,
            'id_sub_jenis_pekerjaan' => $subjenis->id,
            'id_jenis_pengadaan' => Jenispengadaan::query()->create(['jenis_pengadaan' => 'Pengadaan Langsung'])->id,
            'id_unit' => $unit->id,
            'id_khs' => $khs->id,
            'harga_satuan_analisa' => '1234.50',
            'harga_satuan_kontrak' => '2000.00',
        ];
    }
}
