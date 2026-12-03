<?php

namespace Tests\Feature;

use App\Models\Kontrak;
use App\Models\Pelaksana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KontrakControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_kontraks(): void
    {
        $this->get(route('kontraks.index'))->assertRedirectToRoute('login');
        $this->post(route('kontraks.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_kontraks_and_see_khs_and_pelaksana(): void
    {
        $this->actingAs(User::factory()->create());
        $pelaksana = Pelaksana::query()->create(['nama_pelaksana' => 'PT Karya Listrik']);
        $khs = $pelaksana->khs()->create([
            'nama_khs' => 'KHS Distribusi',
            'pagu_khs' => 5000000,
            'total_nilai_kontrak' => 0,
        ]);
        $data = [
            'id_khs' => $khs->id,
            'uraian_kontrak' => 'Pembangunan Jaringan',
            'jenis_kontrak' => 'KHS',
            'nilai_kontrak' => '1500000.75',
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('kontraks.index'));
        $this->get(route('kontraks.create'))->assertOk()
            ->assertSeeText('KHS Distribusi')
            ->assertSee('value="KHS"', false)
            ->assertSee('value="NON KHS"', false);
        $this->post(route('kontraks.store'), $data)->assertRedirectToRoute('kontraks.index');

        $kontrak = $khs->kontrak()->sole();
        $this->assertDatabaseHas(Kontrak::class, $data);
        $this->get(route('kontraks.index'))->assertOk()
            ->assertSeeTextInOrder(['Pembangunan Jaringan', 'KHS Distribusi', 'PT Karya Listrik', 'KHS', '1500000.75']);
        $this->get(route('kontraks.edit', $kontrak))->assertOk()
            ->assertSee('value="KHS" selected', false);

        $data['jenis_kontrak'] = 'NON KHS';
        $this->put(route('kontraks.update', $kontrak), $data)->assertRedirectToRoute('kontraks.index');
        $this->assertDatabaseHas(Kontrak::class, ['id' => $kontrak->id, ...$data]);

        $this->delete(route('kontraks.destroy', $kontrak))->assertRedirectToRoute('kontraks.index');
        $this->assertModelMissing($kontrak);
    }

    public function test_kontrak_rejects_invalid_input(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('kontraks.create'))->assertOk()->assertSee(route('khs.create'));
        $this->post(route('kontraks.store'), [
            'id_khs' => 999,
            'uraian_kontrak' => str_repeat('A', 256),
            'jenis_kontrak' => 'Lainnya',
            'nilai_kontrak' => -1,
        ])->assertSessionHasErrors(['id_khs', 'uraian_kontrak', 'jenis_kontrak', 'nilai_kontrak']);
        $this->assertDatabaseEmpty(Kontrak::class);
    }
}
