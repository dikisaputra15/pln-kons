<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\Uid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_programs(): void
    {
        $this->get(route('programs.index'))->assertRedirectToRoute('login');
        $this->post(route('programs.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_programs_for_a_unit(): void
    {
        $this->actingAs(User::factory()->create());
        $uid = Uid::query()->create(['kode_unit_induk' => 'UID01', 'nama_unit_induk' => 'Unit Induk Banten']);
        $unit = $uid->unit()->create(['kode_unit' => 'U01', 'nama_unit' => 'Unit Tangerang']);
        $otherUid = Uid::query()->create(['kode_unit_induk' => 'UID02', 'nama_unit_induk' => 'UID Jakarta']);
        $data = ['id_unit_induk' => $uid->id, 'id_unit' => $unit->id, 'nama_program' => 'Perluasan Jaringan'];

        $this->get(route('home'))->assertOk()->assertSee(route('programs.index'));
        $this->get(route('programs.create'))->assertOk()->assertSeeText('U01 — Unit Tangerang');
        $this->post(route('programs.store'), [...$data, 'id_unit_induk' => $otherUid->id])
            ->assertSessionHasErrors('id_unit');
        $this->post(route('programs.store'), $data)->assertRedirectToRoute('programs.index');
        $this->assertDatabaseHas(Program::class, $data);
        $program = $unit->program()->sole();

        $this->get(route('programs.index'))->assertOk()
            ->assertSeeTextInOrder(['Perluasan Jaringan', 'Unit Induk Banten', 'U01 — Unit Tangerang', 'Rp 0,00', '—']);
        $this->get(route('programs.edit', $program))->assertOk()
            ->assertSee('data-induk="'.$uid->id.'" selected', false)
            ->assertSeeText('Tanpa Unit (tingkat UID)');

        $updatedData = ['id_unit_induk' => $otherUid->id, 'nama_program' => 'Penguatan Jaringan'];
        $this->put(route('programs.update', $program), $updatedData)->assertRedirectToRoute('programs.index');
        $this->assertDatabaseHas(Program::class, ['id' => $program->id, ...$updatedData, 'id_unit' => null]);
        $this->get(route('programs.index'))->assertOk()->assertSeeTextInOrder(['Penguatan Jaringan', 'UID Jakarta', '—']);

        $this->delete(route('programs.destroy', $program))->assertRedirectToRoute('programs.index');
        $this->assertModelMissing($program);
    }

    public function test_program_can_be_created_for_a_uid_without_units(): void
    {
        $this->actingAs(User::factory()->create());
        $uid = Uid::query()->create(['kode_unit_induk' => 'UID01', 'nama_unit_induk' => 'UID Banten']);
        $data = ['id_unit_induk' => $uid->id, 'nama_program' => 'Program UID'];

        $this->get(route('programs.create'))->assertOk()->assertSeeText('UID Banten');
        $this->post(route('programs.store'), [...$data, 'pagu' => 900])->assertRedirectToRoute('programs.index');
        $this->assertDatabaseHas(Program::class, [...$data, 'id_unit' => null, 'pagu' => 0]);
    }

    public function test_program_requires_an_existing_uid_and_valid_name(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('programs.create'))->assertOk()->assertSee(route('uids.create'));
        $this->post(route('programs.store'), [
            'id_unit' => 999,
            'nama_program' => str_repeat('A', 256),
            'id_unit_induk' => 999,
        ])->assertSessionHasErrors(['id_unit', 'nama_program', 'id_unit_induk']);

        $this->assertDatabaseEmpty(Program::class);
    }
}
