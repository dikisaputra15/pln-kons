<?php

namespace Tests\Feature;

use App\Models\Jenis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JenisControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_jenis(): void
    {
        $this->get(route('jenis.index'))->assertRedirectToRoute('login');
        $this->post(route('jenis.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_jenis_from_the_master_menu(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('home'))->assertOk()->assertSee(route('jenis.index'));
        $this->get(route('jenis.create'))->assertOk()->assertSee('name="nama_jenis"', false);

        $this->post(route('jenis.store'), ['nama_jenis' => 'Material'])
            ->assertRedirectToRoute('jenis.index');

        $jenis = Jenis::query()->sole();
        $this->get(route('jenis.index'))->assertOk()->assertSeeText('Material');
        $this->get(route('jenis.edit', $jenis))->assertOk()->assertSee('value="Material"', false);

        $this->put(route('jenis.update', $jenis), ['nama_jenis' => 'Peralatan'])
            ->assertRedirectToRoute('jenis.index');
        $this->assertDatabaseHas(Jenis::class, ['id' => $jenis->id, 'nama_jenis' => 'Peralatan']);

        $this->delete(route('jenis.destroy', $jenis))->assertRedirectToRoute('jenis.index');
        $this->assertModelMissing($jenis);
    }

    public function test_jenis_requires_text_within_the_column_limit(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ([[], ['nama_jenis' => ['Material']], ['nama_jenis' => str_repeat('x', 256)]] as $data) {
            $this->post(route('jenis.store'), $data)->assertSessionHasErrors('nama_jenis');
        }

        $this->assertDatabaseEmpty(Jenis::class);
    }
}
