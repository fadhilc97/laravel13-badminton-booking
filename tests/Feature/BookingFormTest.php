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
        Role::create(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $this->actingAs($user);

        Livewire::test(CreateBooking::class)
            ->fillForm([
                'start_time' => '09:00',
                'end_time' => '11:30',
            ])
            ->assertSchemaStateSet([
                'end_time' => '11:30',
            ]);
    }
}
