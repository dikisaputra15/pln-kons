<?php

namespace Tests\Feature;

use App\Models\Pelaksana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelaksanaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_pelaksanas(): void
    {
        $this->get(route('pelaksanas.index'))->assertRedirectToRoute('login');
        $this->post(route('pelaksanas.store'), ['nama_pelaksana' => 'PT Karya Listrik'])
            ->assertRedirectToRoute('login');

        $this->assertDatabaseEmpty(Pelaksana::class);
    }

    public function test_signed_in_users_can_manage_a_pelaksana_from_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['nama_pelaksana' => 'PT Karya Listrik'];

        $this->get(route('home'))->assertOk()->assertSee(route('pelaksanas.index'));
        $this->get(route('pelaksanas.index'))->assertOk()->assertSeeText('Belum ada data pelaksana.');
        $this->get(route('pelaksanas.create'))->assertOk()->assertSeeText('Tambah Pelaksana');

        $this->post(route('pelaksanas.store'), $data)->assertRedirectToRoute('pelaksanas.index');
        $pelaksana = Pelaksana::query()->sole();
        $this->assertDatabaseHas(Pelaksana::class, $data);
        $this->get(route('pelaksanas.index'))->assertOk()->assertSeeText($data['nama_pelaksana']);
        $this->get(route('pelaksanas.edit', $pelaksana))->assertOk()->assertSee($data['nama_pelaksana']);

        $data['nama_pelaksana'] = 'PT Mitra Teknik';
        $this->put(route('pelaksanas.update', $pelaksana), $data)->assertRedirectToRoute('pelaksanas.index');
        $this->assertDatabaseHas(Pelaksana::class, ['id' => $pelaksana->id, ...$data]);

        $this->delete(route('pelaksanas.destroy', $pelaksana))->assertRedirectToRoute('pelaksanas.index');
        $this->assertModelMissing($pelaksana);
        $this->get(route('pelaksanas.edit', $pelaksana))->assertNotFound();
    }

    public function test_pelaksana_name_is_required_and_limited_to_255_characters(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('pelaksanas.store'))
            ->assertSessionHasErrors([
                'nama_pelaksana' => 'Nama pelaksana wajib diisi.',
            ]);

        $this->post(route('pelaksanas.store'), ['nama_pelaksana' => str_repeat('a', 256)])
            ->assertSessionHasErrors(['nama_pelaksana' => 'Nama pelaksana maksimal 255 karakter.']);

        $this->assertDatabaseEmpty(Pelaksana::class);
    }
}
