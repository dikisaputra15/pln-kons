<?php

namespace Tests\Feature;

use App\Models\Satuan;
use App\Models\Stokmaterial;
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
        $data = [
            'id_satuan' => $satuan->id,
            'nama_material' => 'Tiang Beton',
            'stok_sap' => '12',
            'stok_fisik' => '8',
            'kebutuhan_jangka_panjang' => '20 batang',
            'kebutuhan_jangka_pendek' => '4 batang',
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('stokmaterials.index'));
        $this->get(route('stokmaterials.create'))->assertOk()->assertSeeText('Batang');
        $this->post(route('stokmaterials.store'), $data)->assertRedirectToRoute('stokmaterials.index');

        $stokmaterial = Stokmaterial::query()->sole();
        $this->assertDatabaseHas('stokmaterials', $data);
        $this->get(route('stokmaterials.index'))->assertOk()->assertSeeTextInOrder([
            'Tiang Beton', 'Batang', '12', '8', '20 batang', '4 batang',
        ]);
        $this->get(route('stokmaterials.edit', $stokmaterial))->assertOk()->assertSee('value="20 batang"', false);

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
}
