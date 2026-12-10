<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Jenis;
use App\Models\Jenispekerjaan;
use App\Models\Jenispengadaan;
use App\Models\Kategori;
use App\Models\Khs;
use App\Models\Listtemplate;
use App\Models\Pelaksana;
use App\Models\Satuan;
use App\Models\Subjenispekerjaan;
use App\Models\Template;
use App\Models\Uid;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_templates(): void
    {
        $this->get(route('templates.index'))->assertRedirectToRoute('login');
        $this->post(route('templates.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_templates_and_see_related_data(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->templateData();

        $this->get(route('home'))->assertOk()->assertSee(route('templates.index'));
        $this->get(route('templates.create'))->assertOk()->assertSeeText('Kabel Tembaga');
        $this->post(route('templates.store'), $data)->assertRedirectToRoute('templates.index');

        $template = Template::query()->sole();
        $this->get(route('templates.index'))->assertOk()->assertSeeTextInOrder([
            'Instalasi Jaringan', 'Paket Instalasi', 'Kabel Tembaga', 'Jenis Material', 'Meter Persegi',
            'Kategori Teknik', 'Pemasangan Kabel', 'Kabel Tanah', 'Pengadaan Langsung', 'UID Jakarta',
            'Unit Menteng', '1,25', '2.345,67',
        ]);
        $this->get(route('templates.edit', $template))->assertOk()->assertSee('value="2345.67"', false);

        $data['koefisien'] = '2.50';
        $this->put(route('templates.update', $template), $data)->assertRedirectToRoute('templates.index');
        $this->assertSame('2.50', $template->refresh()->koefisien);

        $this->delete(route('templates.destroy', $template))->assertRedirectToRoute('templates.index');
        $this->assertModelMissing($template);
    }

    public function test_templates_validate_references_and_decimal_values(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('templates.store'), [
            'id_list_template' => 100,
            'id_item' => 100,
            'koefisien' => '1.234',
            'harga_satuan_item' => '1000000.00',
        ])->assertSessionHasErrors(['id_list_template', 'id_item', 'koefisien', 'harga_satuan_item']);
        $this->assertDatabaseEmpty(Template::class);
    }

    /** @return array<string, int|string> */
    private function templateData(): array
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

        $listtemplate = Listtemplate::query()->create([
            'id_kategori' => $kategori->id,
            'id_satuan' => Satuan::query()->create(['nama_satuan' => 'Paket Instalasi'])->id,
            'uraian_template' => 'Instalasi Jaringan',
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
            'id_list_template' => $listtemplate->id,
            'id_item' => $item->id,
            'koefisien' => '1.25',
            'harga_satuan_item' => '2345.67',
        ];
    }
}
