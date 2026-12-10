<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Listtemplate;
use App\Models\Satuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListtemplateControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_view_or_create_templates(): void
    {
        $this->get(route('listtemplates.index'))->assertRedirectToRoute('login');
        $this->post(route('listtemplates.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_templates_from_the_proses_menu(): void
    {
        $this->actingAs(User::factory()->create());
        $kategori = Kategori::query()->create(['kategori' => 'Instalasi']);
        $satuan = Satuan::query()->create(['nama_satuan' => 'Meter']);
        $data = [
            'id_kategori' => $kategori->id,
            'id_satuan' => $satuan->id,
            'uraian_template' => 'Pemasangan Kabel',
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('listtemplates.index'));
        $this->get(route('listtemplates.create'))->assertOk()->assertSeeTextInOrder(['Instalasi', 'Meter']);
        $this->post(route('listtemplates.store'), $data)->assertRedirectToRoute('listtemplates.index');
        $this->assertDatabaseHas(Listtemplate::class, $data);

        $template = $kategori->listTemplate()->sole();
        $this->assertTrue($satuan->listTemplate()->sole()->is($template));
        $this->get(route('listtemplates.index'))->assertOk()
            ->assertSeeTextInOrder(['Instalasi', 'Meter', 'Pemasangan Kabel']);
        $this->get(route('listtemplates.edit', $template))->assertOk()->assertSeeText('Ubah List Template');

        $kategoriBaru = Kategori::query()->create(['kategori' => 'Perawatan']);
        $satuanBaru = Satuan::query()->create(['nama_satuan' => 'Unit']);
        $data = [
            'id_kategori' => $kategoriBaru->id,
            'id_satuan' => $satuanBaru->id,
            'uraian_template' => 'Penggantian Kabel',
        ];
        $this->put(route('listtemplates.update', $template), $data)->assertRedirectToRoute('listtemplates.index');
        $this->assertDatabaseHas(Listtemplate::class, ['id' => $template->id, ...$data]);

        $this->delete(route('listtemplates.destroy', $template))->assertRedirectToRoute('listtemplates.index');
        $this->assertModelMissing($template);
    }

    public function test_templates_require_existing_category_and_unit_and_a_valid_description(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('listtemplates.create'))->assertOk()
            ->assertSee(route('kategoris.create'))
            ->assertSee(route('satuans.create'));

        $this->post(route('listtemplates.store'), [
            'id_kategori' => 999,
            'id_satuan' => 999,
            'uraian_template' => str_repeat('x', 256),
        ])->assertSessionHasErrors(['id_kategori', 'id_satuan', 'uraian_template']);

        $this->assertDatabaseEmpty(Listtemplate::class);
    }
}
