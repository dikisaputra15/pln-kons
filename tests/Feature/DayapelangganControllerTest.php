<?php

namespace Tests\Feature;

use App\Models\Daya;
use App\Models\Dayapelanggan;
use App\Models\Tarif;
use App\Models\User;
use Database\Factories\ListrabFactory;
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
        $list = ListrabFactory::new()->create(['id_pelanggan' => '001234567890']);
        foreach (['R1' => [900], 'R2' => [2200, 3500]] as $name => $powers) {
            $tarif = Tarif::query()->create(['nama_tarif' => $name]);
            foreach ($powers as $power) {
                Daya::query()->create(['id_tarif' => $tarif->id, 'daya' => $power, 'rp_tarif' => 1444]);
            }
        }

        $data = [
            'id_list_rab' => $list->id,
            'tarif_awal' => 'R1',
            'jumlah_plg' => 17,
            'daya_awal' => 900,
            'tarif_akhir' => 'R2',
            'daya_akhir' => 2200,
        ];

        $this->get(route('home'))->assertOk()->assertSee(route('dayapelanggans.index'));
        $this->get(route('dayapelanggans.create'))->assertOk()->assertSeeTextInOrder(['ID Pelanggan', '001234567890', 'Uraian', 'Jumlah PLG', 'Tarif Awal', 'Daya Awal', 'Tarif Akhir', 'Daya Akhir']);
        $this->post(route('dayapelanggans.store'), [...$data, 'daya_awal' => 2200, 'daya_akhir' => 900])
            ->assertSessionHasErrors(['daya_awal', 'daya_akhir']);
        $this->post(route('dayapelanggans.store'), $data)->assertRedirectToRoute('dayapelanggans.index');
        $this->assertDatabaseHas(Dayapelanggan::class, [...$data, 'id_pelanggan' => '001234567890']);

        $dayapelanggan = Dayapelanggan::query()->sole();

        $this->get(route('dayapelanggans.index'))->assertOk()
            ->assertSeeTextInOrder(['Uraian', '001234567890', 'Pelanggan A', '17', 'R1', '900', 'R2', '2200']);
        $this->get(route('dayapelanggans.edit', $dayapelanggan))->assertOk()->assertSee('value="R1" selected', false);

        foreach ([null, 0, 1.5, 4294967296] as $invalidCount) {
            $this->put(route('dayapelanggans.update', $dayapelanggan), [...$data, 'jumlah_plg' => $invalidCount])
                ->assertSessionHasErrors('jumlah_plg');
        }

        $data['jumlah_plg'] = 1;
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
            ->assertSessionHasErrors(['id_list_rab', 'tarif_awal', 'daya_awal', 'tarif_akhir', 'daya_akhir']);

        $this->assertDatabaseEmpty(Dayapelanggan::class);
    }
}
