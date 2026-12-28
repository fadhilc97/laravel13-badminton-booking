<?php

namespace Tests\Feature;

use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BookingStatusAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_actions_follow_booking_status(): void
    {
        $this->actingAs($this->createAdmin());

        $completed = $this->createBooking('completed');
        $pending = $this->createBooking('pending');
        $cancelled = $this->createBooking('cancelled');

        Livewire::test(ListBookings::class)
            ->assertTableActionVisible('view', $completed)
            ->assertTableActionHidden('edit', $completed)
            ->assertTableActionVisible('edit', $pending)
            ->assertTableActionHidden('view', $pending)
            ->assertTableActionHidden('view', $cancelled)
            ->assertTableActionHidden('edit', $cancelled);
    }

    public function test_completed_booking_can_only_access_view_page(): void
    {
        $this->actingAs($this->createAdmin());

        $completed = $this->createBooking('completed');

        $this->get(BookingResource::getUrl('view', ['record' => $completed]))->assertOk();
        $this->get(BookingResource::getUrl('edit', ['record' => $completed]))->assertForbidden();
    }

    public function test_pending_booking_can_only_access_edit_page(): void
    {
        $this->actingAs($this->createAdmin());

        $pending = $this->createBooking('pending');

        $this->get(BookingResource::getUrl('edit', ['record' => $pending]))->assertOk();
        $this->get(BookingResource::getUrl('view', ['record' => $pending]))->assertForbidden();
    }

    private function createAdmin(): User
    {
        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        return $user;
    }

    private function createBooking(string $status): Booking
    {
        return Booking::query()->create([
            'customer_name' => 'Budi',
            'customer_contact' => '08123456789',
            'starts_at' => Carbon::parse('2026-12-28 18:00:00'),
            'ends_at' => Carbon::parse('2026-12-28 19:00:00'),
            'total_amount' => 50000,
            'status' => $status,
            'payment_status' => 'unpaid',
        ]);
    }
}
