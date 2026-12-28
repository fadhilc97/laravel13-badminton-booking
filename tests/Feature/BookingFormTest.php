<?php

namespace Tests\Feature;

use App\Filament\Resources\Bookings\Pages\CreateBooking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BookingFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_end_time_defaults_to_one_hour_after_start_time(): void
    {
        $this->travelTo('2026-12-28 08:00:00');

        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        Livewire::test(CreateBooking::class)
            ->fillForm([
                'start_time' => '09:00',
            ])
            ->assertSchemaStateSet([
                'end_time' => '10:00',
            ]);
    }

    public function test_end_time_can_still_be_changed_after_start_time_is_set(): void
    {
        $this->travelTo('2026-12-28 08:00:00');

        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        Livewire::test(CreateBooking::class)
            ->fillForm([
                'start_time' => '09:00',
                'end_time' => '12:00',
            ])
            ->assertSchemaStateSet([
                'end_time' => '12:00',
            ]);
    }

    public function test_start_time_before_current_time_is_rejected(): void
    {
        $this->travelTo('2026-12-28 18:00:00');

        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        Livewire::test(CreateBooking::class)
            ->fillForm([
                'schedule_date' => '2026-12-28',
                'start_time' => '17:00',
                'end_time' => '19:00',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'start_time' => 'Jam mulai tidak boleh sebelum waktu sekarang.',
            ]);
    }

    public function test_start_time_with_minutes_other_than_zero_is_rejected(): void
    {
        $this->travelTo('2026-12-28 08:00:00');

        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        Livewire::test(CreateBooking::class)
            ->fillForm([
                'schedule_date' => '2026-12-28',
                'start_time' => '18:30',
                'end_time' => '20:00',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'start_time' => static fn (array $failedRules, array $messages): bool => in_array('Format jam harus HH:00 (24 jam), misal 18:00.', $messages, true),
            ]);
    }

    public function test_end_time_with_minutes_other_than_zero_is_rejected(): void
    {
        $this->travelTo('2026-12-28 08:00:00');

        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        Livewire::test(CreateBooking::class)
            ->fillForm([
                'schedule_date' => '2026-12-28',
                'start_time' => '18:00',
                'end_time' => '19:30',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'end_time' => static fn (array $failedRules, array $messages): bool => in_array('Format jam harus HH:00 (24 jam), misal 18:00.', $messages, true),
            ]);
    }

    public function test_end_time_equal_to_start_time_is_rejected(): void
    {
        $this->travelTo('2026-12-28 08:00:00');

        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        Livewire::test(CreateBooking::class)
            ->fillForm([
                'schedule_date' => '2026-12-28',
                'start_time' => '18:00',
                'end_time' => '18:00',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'end_time' => 'Jam selesai harus setelah jam mulai.',
            ]);
    }

    public function test_end_time_before_start_time_is_rejected(): void
    {
        $this->travelTo('2026-12-28 08:00:00');

        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        Livewire::test(CreateBooking::class)
            ->fillForm([
                'schedule_date' => '2026-12-28',
                'start_time' => '19:00',
                'end_time' => '18:00',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'end_time' => 'Jam selesai harus setelah jam mulai.',
            ]);
    }
}
