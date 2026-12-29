<?php

namespace Tests\Feature;

use App\Filament\Widgets\TodayBookingsWidget;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Court;
use App\Models\Price;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class TodayBookingsWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_lists_todays_orders(): void
    {
        $this->travelTo('2026-12-29 10:00:00');

        $courtOne = Court::query()->create(['name' => 'Lapangan 1']);
        $courtTwo = Court::query()->create(['name' => 'Lapangan 2']);
        $price = Price::query()->create(['name' => 'Reguler', 'amount' => 50000]);

        $this->createBooking('Andi', '0812-0000-0001', $courtOne, $price, '2026-12-29 08:00:00', '2026-12-29 10:00:00', 'paid', 100000);
        $this->createBooking('Budi', '0812-0000-0002', $courtTwo, $price, '2026-12-29 09:00:00', '2026-12-29 10:00:00', 'unpaid', 50000);
        $this->createBooking('Batal', '0812-0000-0003', $courtOne, $price, '2026-12-29 11:00:00', '2026-12-29 12:00:00', 'unpaid', 50000, 'cancelled');
        $this->createBooking('Kemarin', '0812-0000-0004', $courtOne, $price, '2026-12-28 08:00:00', '2026-12-28 09:00:00', 'unpaid', 50000);

        Livewire::test(TodayBookingsWidget::class)
            ->assertSee('Daftar pesanan hari ini')
            ->assertSee('Lihat jadwal lapangan')
            ->assertSee('Jam')
            ->assertSee('Lapangan')
            ->assertSee('Pemesan')
            ->assertSee('Telepon')
            ->assertSee('Total')
            ->assertSee('Status')
            ->assertSee('Aksi')
            ->assertSee('08.00–10.00')
            ->assertSee('Andi')
            ->assertSee('0812-0000-0001')
            ->assertSee('Rp100.000')
            ->assertSee('Sudah Bayar')
            ->assertSee('09.00–10.00')
            ->assertSee('Budi')
            ->assertSee('Rp50.000')
            ->assertSee('Belum Bayar')
            ->assertSee('Tandai Sudah Bayar')
            ->assertDontSee('Batal')
            ->assertDontSee('Kemarin');
    }

    public function test_mark_as_paid_updates_booking_and_records_payment(): void
    {
        $this->travelTo('2026-12-29 10:00:00');

        $court = Court::query()->create(['name' => 'Lapangan 1']);
        $price = Price::query()->create(['name' => 'Reguler', 'amount' => 50000]);

        $booking = $this->createBooking('Budi', '0812-0000-0002', $court, $price, '2026-12-29 09:00:00', '2026-12-29 10:00:00', 'unpaid', 50000);

        Livewire::test(TodayBookingsWidget::class)
            ->call('markAsPaid', $booking->getKey())
            ->assertDispatched('booking-updated')
            ->assertSee('Sudah Bayar')
            ->assertDontSee('Tandai Sudah Bayar');

        $booking->refresh();

        $this->assertSame('paid', $booking->payment_status);
        $this->assertSame('completed', $booking->status);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->getKey(),
            'amount' => 50000,
            'status' => 'done',
        ]);
    }

    private function createBooking(
        string $name,
        string $contact,
        Court $court,
        Price $price,
        string $startsAt,
        string $endsAt,
        string $paymentStatus,
        int $totalAmount,
        string $status = 'pending',
    ): Booking {
        $start = Carbon::parse($startsAt);
        $end = Carbon::parse($endsAt);

        $booking = Booking::query()->create([
            'customer_name' => $name,
            'customer_contact' => $contact,
            'starts_at' => $start,
            'ends_at' => $end,
            'total_amount' => $totalAmount,
            'status' => $paymentStatus === 'paid' ? 'completed' : $status,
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
