<?php

namespace Tests\Feature;

use App\Models\Khs;
use App\Models\Pelaksana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KhsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_khs(): void
    {
        $this->get(route('khs.index'))->assertRedirectToRoute('login');
        $this->post(route('khs.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_khs_for_a_pelaksana(): void
    {
        $this->actingAs(User::factory()->create());
        $pelaksana = Pelaksana::query()->create(['nama_pelaksana' => 'PT Karya Listrik']);
        $otherPelaksana = Pelaksana::query()->create(['nama_pelaksana' => 'PT Mitra Teknik']);
        $data = ['id_pelaksana' => $pelaksana->id, 'no_kontrak' => '001/KHS-A', 'nama_khs' => 'Pembangunan Jaringan', 'pagu_khs' => '1500000.75'];

        $this->get(route('home'))->assertOk()->assertSee(route('khs.index'));
        $this->get(route('khs.create'))->assertOk()->assertSeeText('PT Karya Listrik');
        $this->post(route('khs.store'), [...$data, 'pagu_khs' => 'Rp 1.500.000,75', 'total_nilai_kontrak' => 999])->assertRedirectToRoute('khs.index');
        $this->assertDatabaseHas(Khs::class, $data);

        $khs = $pelaksana->khs()->sole();
        $this->assertEquals(0, $khs->total_nilai_kontrak);
        foreach (['A' => 900000, 'B' => 100000.25] as $name => $amount) {
            $contract = $khs->kontrak()->create(['uraian_kontrak' => $name, 'jenis_kontrak' => 'KHS']);
            $contract->nilai_kontrak = $amount;
            $contract->save();
        }

        $this->get(route('khs.index'))->assertOk()
            ->assertSeeTextInOrder(['Pembangunan Jaringan', '001/KHS-A', 'PT Karya Listrik', 'Rp 1.500.000,75', 'Rp 1.000.000,25']);
        $this->get(route('khs.edit', $khs))->assertOk()
            ->assertSee('value="'.$pelaksana->id.'" selected', false)
            ->assertSee('value="001/KHS-A"', false)
            ->assertSee('value="1.500.000,75"', false)
            ->assertSee('value="Rp 1.000.000,25"', false);

        $updatedData = ['id_pelaksana' => $otherPelaksana->id, 'no_kontrak' => '001/KHS-A', 'nama_khs' => 'Penggantian Jaringan', 'pagu_khs' => 2500000];
        $this->put(route('khs.update', $khs), $updatedData)->assertRedirectToRoute('khs.index');
        $this->assertDatabaseHas(Khs::class, ['id' => $khs->id, ...$updatedData]);

        $this->post(route('khs.store'), $data)->assertSessionHasErrors('no_kontrak');
        $otherKhs = Khs::query()->create([...$data, 'no_kontrak' => '002/KHS-A']);
        $this->put(route('khs.update', $khs), [...$updatedData, 'no_kontrak' => $otherKhs->no_kontrak])
            ->assertSessionHasErrors('no_kontrak');

        $this->delete(route('khs.destroy', $khs))->assertRedirectToRoute('khs.index');
        $this->assertModelMissing($khs);
    }

    public function test_khs_requires_an_existing_pelaksana_valid_name_and_valid_amounts(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('khs.create'))->assertOk()->assertSee(route('pelaksanas.create'));
        $this->post(route('khs.store'), [
            'id_pelaksana' => 999,
            'nama_khs' => str_repeat('A', 256),
            'pagu_khs' => -1,
            'total_nilai_kontrak' => '1e999',
        ])->assertSessionHasErrors(['id_pelaksana', 'no_kontrak', 'nama_khs', 'pagu_khs']);

        $this->assertDatabaseEmpty(Khs::class);
    }
}
