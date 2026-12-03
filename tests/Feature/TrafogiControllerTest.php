<?php

namespace Tests\Feature;

use App\Models\Trafogi;
use App\Models\Uid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrafogiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_trafogis(): void
    {
        $this->get(route('trafogis.index'))->assertRedirectToRoute('login');
        $this->post(route('trafogis.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_trafogis_and_see_calculated_values(): void
    {
        $this->actingAs(User::factory()->create());
        $uid = Uid::query()->create(['kode_unit_induk' => 'UID01', 'nama_unit_induk' => 'Unit Induk Banten']);
        $unit = $uid->unit()->create(['kode_unit' => 'U01', 'nama_unit' => 'Unit Tangerang']);
        $gi = $unit->gi()->create(['nama_gi' => 'GI Cikokol']);

        $data = [
            'id_gi' => $gi->id,
            'nama_trafo_gi' => 'Trafo 1',
            'kapasitas_ampere' => 1000.5,
            'beban_tertinggi_ampere' => 800,
            'beban_rata_ampere' => 600,
            'kapasitas_mva' => 1,
            'hasil_beban_tertinggi_ampere' => 1,
            'hasil_beban_rata_ampere' => 1,
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('trafogis.index'));
        $this->get(route('trafogis.create'))->assertOk()->assertSeeText('GI Cikokol');
        $this->post(route('trafogis.store'), $data)->assertRedirectToRoute('trafogis.index');

        $trafogi = $gi->trafogi()->sole();
        $this->assertSame('34.66', $trafogi->kapasitas_mva);
        $this->assertSame('27.71', $trafogi->hasil_beban_tertinggi_ampere);
        $this->assertSame('20.78', $trafogi->hasil_beban_rata_ampere);
        $this->get(route('trafogis.index'))->assertOk()->assertSeeTextInOrder([
            'Trafo 1', 'GI Cikokol', '1000.5', '34.66', '800', '27.71', '600', '20.78',
        ]);
        $this->get(route('trafogis.edit', $trafogi))->assertOk()->assertSee('value="'.$gi->id.'" selected', false);

        $this->put(route('trafogis.update', $trafogi), array_replace($data, [
            'nama_trafo_gi' => 'Trafo Utama',
            'kapasitas_ampere' => 2000,
            'beban_tertinggi_ampere' => 1000,
            'beban_rata_ampere' => 0,
        ]))->assertRedirectToRoute('trafogis.index');

        $trafogi->refresh();
        $this->assertSame('Trafo Utama', $trafogi->nama_trafo_gi);
        $this->assertSame('69.28', $trafogi->kapasitas_mva);
        $this->assertSame('34.64', $trafogi->hasil_beban_tertinggi_ampere);
        $this->assertSame('0.00', $trafogi->hasil_beban_rata_ampere);

        $this->delete(route('trafogis.destroy', $trafogi))->assertRedirectToRoute('trafogis.index');
        $this->assertModelMissing($trafogi);
    }

    public function test_invalid_trafogi_inputs_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('trafogis.create'))->assertOk()->assertSee(route('gis.create'));
        $this->post(route('trafogis.store'), [
            'id_gi' => 999,
            'nama_trafo_gi' => str_repeat('X', 256),
            'kapasitas_ampere' => 29000000,
            'beban_tertinggi_ampere' => -1,
            'beban_rata_ampere' => 'abc',
        ])->assertSessionHasErrors([
            'id_gi', 'nama_trafo_gi', 'kapasitas_ampere', 'beban_tertinggi_ampere', 'beban_rata_ampere',
        ]);

        $this->assertDatabaseEmpty(Trafogi::class);
    }
}
