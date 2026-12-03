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
        $otherUnit = $uid->unit()->create(['kode_unit' => 'U02', 'nama_unit' => 'Unit Serang']);
        $data = ['id_unit' => $unit->id, 'nama_program' => 'Perluasan Jaringan', 'pagu' => '1500000.75'];

        $this->get(route('home'))->assertOk()->assertSee(route('programs.index'));
        $this->get(route('programs.create'))->assertOk()->assertSeeText('U01 — Unit Tangerang');
        $this->post(route('programs.store'), $data)->assertRedirectToRoute('programs.index');
        $this->assertDatabaseHas(Program::class, $data);

        $program = $unit->program()->sole();

        $this->get(route('programs.index'))->assertOk()
            ->assertSeeTextInOrder(['Perluasan Jaringan', 'Unit Induk Banten', 'U01 — Unit Tangerang', '1500000.75']);
        $this->get(route('programs.edit', $program))->assertOk()
            ->assertSee('value="'.$unit->id.'" selected', false)
            ->assertSee('value="1500000.75"', false);

        $updatedData = ['id_unit' => $otherUnit->id, 'nama_program' => 'Penguatan Jaringan', 'pagu' => 2500000];
        $this->put(route('programs.update', $program), $updatedData)->assertRedirectToRoute('programs.index');
        $this->assertDatabaseHas(Program::class, ['id' => $program->id, ...$updatedData]);

        $this->delete(route('programs.destroy', $program))->assertRedirectToRoute('programs.index');
        $this->assertModelMissing($program);
    }

    public function test_program_requires_an_existing_unit_valid_name_and_nonnegative_pagu(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('programs.create'))->assertOk()->assertSee(route('units.create'));
        $this->post(route('programs.store'), [
            'id_unit' => 999,
            'nama_program' => str_repeat('A', 256),
            'pagu' => -1,
        ])->assertSessionHasErrors(['id_unit', 'nama_program', 'pagu']);

        $this->assertDatabaseEmpty(Program::class);
    }
}
