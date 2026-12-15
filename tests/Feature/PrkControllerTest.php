<?php

namespace Tests\Feature;

use App\Models\Prk;
use App\Models\Uid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrkControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_prks(): void
    {
        $this->get(route('prks.index'))->assertRedirectToRoute('login');
        $this->post(route('prks.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_prks_for_a_program(): void
    {
        $this->actingAs(User::factory()->create());
        $uid = Uid::query()->create(['kode_unit_induk' => 'UID01', 'nama_unit_induk' => 'Unit Induk Banten']);
        $unit = $uid->unit()->create(['kode_unit' => 'U01', 'nama_unit' => 'Unit Tangerang']);
        $program = $unit->program()->create(['nama_program' => 'Perluasan Jaringan', 'pagu' => 5000000]);
        $otherProgram = $unit->program()->create(['nama_program' => 'Penguatan Jaringan', 'pagu' => 7000000]);
        $data = ['id_program' => $program->id, 'nama_prk' => 'Pembangunan Jaringan', 'id_unit_induk' => $uid->id, 'id_unit' => $unit->id];

        $this->get(route('home'))->assertOk()->assertSee(route('prks.index'));
        $this->get(route('prks.create'))->assertOk()->assertSeeText('Perluasan Jaringan');
        $this->post(route('prks.store'), $data)->assertRedirectToRoute('prks.index');
        $this->assertDatabaseHas(Prk::class, $data);

        $prk = $program->prk()->sole();

        $this->get(route('prks.index'))->assertOk()
            ->assertSeeTextInOrder(['Pembangunan Jaringan', 'Unit Induk Banten', 'Unit Tangerang', 'Perluasan Jaringan', 'Rp 0,00', '—']);
        $this->get(route('prks.edit', $prk))->assertOk()
            ->assertSee('value="'.$program->id.'" selected', false)
            ->assertSee('Tanpa Unit (tingkat UID)', false);

        $updatedData = ['id_program' => $otherProgram->id, 'nama_prk' => 'Penggantian Jaringan', 'id_unit_induk' => $uid->id, 'id_unit' => null];
        $otherUid = Uid::query()->create(['kode_unit_induk' => 'UID02', 'nama_unit_induk' => 'UID Lain']);
        $this->put(route('prks.update', $prk), [...$data, 'id_unit_induk' => $otherUid->id])
            ->assertSessionHasErrors('id_unit');

        $this->put(route('prks.update', $prk), $updatedData)->assertRedirectToRoute('prks.index');
        $this->assertDatabaseHas(Prk::class, ['id' => $prk->id, ...$updatedData]);

        $this->delete(route('prks.destroy', $prk))->assertRedirectToRoute('prks.index');
        $this->assertModelMissing($prk);
    }

    public function test_prk_requires_an_existing_program_valid_name_and_uid(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('prks.create'))->assertOk()->assertSee(route('programs.create'));
        $this->post(route('prks.store'), [
            'id_program' => 999,
            'nama_prk' => str_repeat('A', 256),
            'id_unit_induk' => 999,
        ])->assertSessionHasErrors(['id_program', 'nama_prk', 'id_unit_induk']);

        $this->assertDatabaseEmpty(Prk::class);
    }
}
