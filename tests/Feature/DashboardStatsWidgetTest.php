<?php

namespace Tests\Feature;

use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Widgets\DashboardStatsWidget;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Court;
use App\Models\Price;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardStatsWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_shows_todays_booking_stats(): void
    {
        $this->travelTo('2026-12-29 10:00:00');

        $courtOne = Court::query()->create(['name' => 'Lapangan 1']);
        $courtTwo = Court::query()->create(['name' => 'Lapangan 2']);
        $price = Price::query()->create(['name' => 'Reguler', 'amount' => 50000]);

        $this->createBooking($courtOne, $price, '2026-12-29 08:00:00', 'paid', 100000);
        $unpaidToday = $this->createBooking($courtTwo, $price, '2026-12-29 09:00:00', 'unpaid', 50000);
        $this->createBooking($courtTwo, $price, '2026-12-29 10:00:00', 'unpaid', 100000);
        $this->createBooking($courtOne, $price, '2026-12-29 11:00:00', 'unpaid', 75000, 'cancelled');
        $yesterday = $this->createBooking($courtOne, $price, '2026-12-28 08:00:00', 'unpaid', 50000);

        $yesterday->payments()->create([
            'paid_date' => '2026-12-28',
            'amount' => 50000,
            'status' => 'done',
        ]);

        $unpaidToday->payments()->create([
            'paid_date' => '2026-12-29',
            'amount' => 30000,
            'status' => 'pending',
        ]);

        Livewire::test(DashboardStatsWidget::class)
            ->assertSee('Pesanan hari ini')
            ->assertSee('Di 2 lapangan')
            ->assertSee('Belum bayar')
            ->assertSee('Perlu ditagih')
            ->assertSee('Total pendapatan hari ini')
            ->assertSee('Rp100.000')
            ->assertSee('Dari pesanan yang sudah dibayar')
            ->assertViewHas('orderCount', 3)
            ->assertViewHas('unpaidCount', 2);
    }

    public function test_dashboard_page_renders_stats_widget(): void
    {
        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Pesanan hari ini')
            ->assertSee('Belum bayar')
            ->assertSee('Total pendapatan hari ini')
            ->assertSee('Buat Pesanan')
            ->assertSee(BookingResource::getUrl('create'), false);
    }

    private function createBooking(
        Court $court,
        Price $price,
        string $startsAt,
        string $paymentStatus,
        int $totalAmount,
        string $status = 'pending',
    ): Booking {
        $start = Carbon::parse($startsAt);
        $end = $start->copy()->addHour();

        $booking = Booking::query()->create([
            'customer_name' => 'Budi',
            'customer_contact' => '08123456789',
            'starts_at' => $start,
            'ends_at' => $end,
            'total_amount' => $totalAmount,
            'status' => $status,
            'payment_status' => $paymentStatus,
        ]);

        BookingItem::query()->create([
            'booking_id' => $booking->id,
            'court_id' => $court->id,
            'court_name' => $court->name,
            'starts_at' => $start,
            'ends_at' => $end,
            'price_per_hour' => $price->amount,
            'price_id' => $price->id,
            'subtotal' => $totalAmount,
        ]);

        return $booking;
    }
}
