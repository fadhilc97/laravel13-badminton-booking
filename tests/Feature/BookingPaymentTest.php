<?php

namespace Tests\Feature;

use App\Events\BookingPaid;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class BookingPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_changing_payment_status_to_paid_records_payment(): void
    {
        $this->travelTo('2026-12-29 10:00:00');

        $booking = $this->createBooking(['payment_status' => 'unpaid']);

        $booking->update(['payment_status' => 'paid']);

        $this->assertDatabaseCount('payments', 1);

        $payment = $booking->payments()->first();

        $this->assertNotNull($payment);
        $this->assertSame($booking->id, $payment->booking_id);
        $this->assertSame(150000, $payment->amount);
        $this->assertSame('done', $payment->status);
        $this->assertSame('2026-12-29', $payment->paid_date->toDateString());
    }

    public function test_booking_paid_event_is_dispatched_when_payment_status_becomes_paid(): void
    {
        Event::fake([BookingPaid::class]);

        $booking = $this->createBooking(['payment_status' => 'unpaid']);

        $booking->update(['payment_status' => 'paid']);

        Event::assertDispatched(BookingPaid::class, fn (BookingPaid $event): bool => $event->booking->is($booking));
    }

    public function test_payment_is_not_recorded_when_payment_status_is_not_paid(): void
    {
        $booking = $this->createBooking(['payment_status' => 'unpaid']);

        $booking->update(['payment_status' => 'dp']);
        $booking->update(['payment_status' => 'unpaid']);

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_creating_booking_with_paid_status_records_payment(): void
    {
        $booking = $this->createBooking(['payment_status' => 'paid']);

        $this->assertDatabaseCount('payments', 1);
        $this->assertSame($booking->id, $booking->payments()->first()?->booking_id);
    }

    public function test_payment_is_not_recorded_again_when_other_fields_change_on_paid_booking(): void
    {
        $booking = $this->createBooking(['payment_status' => 'unpaid']);

        $booking->update(['payment_status' => 'paid']);
        $booking->update(['customer_name' => 'Nama Baru']);

        $this->assertDatabaseCount('payments', 1);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createBooking(array $attributes = []): Booking
    {
        return Booking::query()->create([
            'customer_name' => 'Budi',
            'customer_contact' => '08123456789',
            'starts_at' => '2026-12-29 18:00:00',
            'ends_at' => '2026-12-29 20:00:00',
            'total_amount' => 150000,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            ...$attributes,
        ]);
    }
}
