<?php

namespace Tests\Feature;

use App\Models\Dayapelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DayapelangganControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_daya_pelanggan(): void
    {
        $this->get(route('dayapelanggans.index'))->assertRedirectToRoute('login');
        $this->post(route('dayapelanggans.store'))->assertRedirectToRoute('login');
    }

    public function test_signed_in_users_can_manage_daya_pelanggan(): void
    {
        $this->actingAs(User::factory()->create());
        $data = [
            'id_pelanggan' => '001234567890',
            'tarif_awal' => 'R1',
            'daya_awal' => 900.5,
            'tarif_akhir' => 'R2',
            'daya_akhir' => 2200,
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('dayapelanggans.index'));
        $this->get(route('dayapelanggans.create'))->assertOk()->assertSeeText('ID Pelanggan');
        $this->post(route('dayapelanggans.store'), $data)->assertRedirectToRoute('dayapelanggans.index');
        $this->assertDatabaseHas(Dayapelanggan::class, $data);

        $dayapelanggan = Dayapelanggan::query()->sole();

        $this->get(route('dayapelanggans.index'))->assertOk()
            ->assertSeeTextInOrder(['001234567890', 'R1', '900.5', 'R2', '2200']);
        $this->get(route('dayapelanggans.edit', $dayapelanggan))->assertOk()->assertSee('value="001234567890"', false);

        $data['daya_akhir'] = 3500;
        $this->put(route('dayapelanggans.update', $dayapelanggan), $data)->assertRedirectToRoute('dayapelanggans.index');
        $this->assertDatabaseHas(Dayapelanggan::class, ['id' => $dayapelanggan->id, ...$data]);

        $this->delete(route('dayapelanggans.destroy', $dayapelanggan))->assertRedirectToRoute('dayapelanggans.index');
        $this->assertModelMissing($dayapelanggan);
    }

    public function test_invalid_daya_pelanggan_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('dayapelanggans.create'))
            ->post(route('dayapelanggans.store'), [
                'tarif_awal' => str_repeat('R', 256),
                'daya_awal' => -1,
                'tarif_akhir' => ['R2'],
                'daya_akhir' => '1e999',
            ])
            ->assertRedirectToRoute('dayapelanggans.create')
            ->assertSessionHasErrors(['id_pelanggan', 'tarif_awal', 'daya_awal', 'tarif_akhir', 'daya_akhir']);

        $this->assertDatabaseEmpty(Dayapelanggan::class);
    }
}
