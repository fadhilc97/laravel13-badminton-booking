<?php

namespace Tests\Feature;

use App\Filament\Resources\Bookings\Pages\ViewBooking;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Price;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BookingInfolistTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_infolist_displays_read_only_booking_details(): void
    {
        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        $court = Court::query()->create([
            'name' => 'Lapangan A',
            'is_active' => true,
        ]);

        Court::query()->create([
            'name' => 'Lapangan B',
            'is_active' => true,
        ]);

        $price = Price::query()->create([
            'name' => 'Tarif Reguler',
            'amount' => 50000,
        ]);

        $booking = Booking::query()->create([
            'customer_name' => 'Budi',
            'customer_contact' => '08123456789',
            'starts_at' => Carbon::parse('2026-12-28 18:00:00'),
            'ends_at' => Carbon::parse('2026-12-28 19:00:00'),
            'total_amount' => 50000,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $booking->items()->create([
            'court_id' => $court->getKey(),
            'court_name' => $court->name,
            'starts_at' => $booking->starts_at,
            'ends_at' => $booking->ends_at,
            'price_per_hour' => 50000,
            'price_id' => $price->getKey(),
            'subtotal' => 50000,
        ]);

        Livewire::test(ViewBooking::class, ['record' => $booking->getRouteKey()])
            ->assertOk()
            ->assertSee('Budi')
            ->assertSee('08123456789')
            ->assertSee('28/12/2026')
            ->assertSee('18:00')
            ->assertSee('19:00')
            ->assertSee('Lapangan terpilih')
            ->assertSee('Lapangan A')
            ->assertDontSee('Lapangan B')
            ->assertSee('Lunas')
            ->assertDontSee('Status mengikuti jadwal di atas')
            ->assertDontSee('Tersedia')
            ->assertDontSee('Terisi')
            ->assertDontSeeHtml('type="checkbox"');
    }
}
