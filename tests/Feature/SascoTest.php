<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Corridor;
use App\Models\DriverProfile;
use App\Models\Trip;
use App\Models\User;
use App\Services\PricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SascoTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, bool $verified = true): User
    {
        return User::create([
            'name' => ucfirst($role).' Test',
            'email' => $role.uniqid().'@sasco.ng',
            'password' => bcrypt('password'),
            'role' => $role,
            'phone' => '08030000000',
            'verification_status' => $verified ? 'verified' : 'unverified',
            'is_active' => true,
        ]);
    }

    private function makeTrip(User $driver): Trip
    {
        $corridor = Corridor::create([
            'name' => 'Kubwa → Berger', 'origin' => 'Kubwa', 'destination' => 'Berger',
            'solo_fare' => 4500, 'is_active' => true,
        ]);
        return Trip::create([
            'driver_id' => $driver->id, 'corridor_id' => $corridor->id,
            'departure_at' => now()->addDay(), 'pickup_point' => 'Kubwa junction',
            'dropoff_point' => 'Berger', 'seats_total' => 3, 'seats_booked' => 0,
            'solo_fare' => 4500, 'price_per_seat' => 2700, 'status' => 'scheduled',
        ]);
    }

    public function test_public_pages_load(): void
    {
        $this->seed();
        foreach (['/', '/how-it-works', '/for-riders', '/for-drivers', '/pricing', '/safety', '/routes', '/about', '/faq', '/contact', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/')->assertSee('Up to 40% cheaper');
    }

    public function test_pricing_engine_matches_the_model(): void
    {
        $pricing = app(PricingService::class);
        $this->assertSame(2700, $pricing->sharedFare(4500, 3)); // 40% off
        $this->assertSame(3375, $pricing->sharedFare(4500, 2)); // 25% off
        $this->assertSame(216, $pricing->commission(2700, null)); // 8%
        $this->assertSame(123750, $pricing->weeklyBreakEven()); // 9900 / 8%

        $weekly = new DriverProfile(['plan' => 'weekly', 'weekly_plan_until' => now()->addDays(3)]);
        $this->assertSame(0, $pricing->commission(2700, $weekly));
    }

    public function test_verified_rider_can_book_and_pay(): void
    {
        $driver = $this->makeUser('driver');
        DriverProfile::create(['user_id' => $driver->id, 'is_approved' => true]);
        $rider = $this->makeUser('rider');
        $trip = $this->makeTrip($driver);

        $this->actingAs($rider)
            ->post(route('rider.book', $trip), ['seats' => 2, 'payment_method' => 'card'])
            ->assertRedirect(route('rider.bookings'));

        $booking = Booking::first();
        $this->assertSame(5400, $booking->total_amount);
        $this->assertSame(432, $booking->commission_amount); // 8%
        $this->assertSame(2, $trip->fresh()->seats_booked);

        $this->actingAs($rider)->post(route('rider.bookings.pay', $booking))->assertRedirect();
        $this->assertSame('paid', $booking->payment->fresh()->status);
        $this->assertSame('available', $booking->earning->fresh()->status);
    }

    public function test_unverified_rider_cannot_book(): void
    {
        $driver = $this->makeUser('driver');
        $rider = $this->makeUser('rider', verified: false);
        $trip = $this->makeTrip($driver);

        $this->actingAs($rider)
            ->post(route('rider.book', $trip), ['seats' => 1, 'payment_method' => 'card'])
            ->assertRedirect(route('account.verification'));
        $this->assertSame(0, Booking::count());
    }

    public function test_role_boundaries(): void
    {
        $rider = $this->makeUser('rider');
        $this->actingAs($rider)->get('/admin')->assertRedirect(route('rider.dashboard'));
        $this->actingAs($rider)->get('/driver')->assertRedirect(route('rider.dashboard'));

        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();
    }

    public function test_driver_can_publish_trip_and_switch_to_weekly(): void
    {
        $driver = $this->makeUser('driver');
        DriverProfile::create(['user_id' => $driver->id, 'is_approved' => true]);
        $corridor = Corridor::create([
            'name' => 'Lugbe → Garki', 'origin' => 'Lugbe', 'destination' => 'Garki',
            'solo_fare' => 4000, 'is_active' => true,
        ]);

        $this->actingAs($driver)->post(route('driver.trips.store'), [
            'corridor_id' => $corridor->id,
            'departure_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'pickup_point' => 'Lugbe junction', 'dropoff_point' => 'Garki',
            'seats_total' => 3,
        ])->assertRedirect(route('driver.trips'));

        $this->assertSame(2400, Trip::first()->price_per_seat); // 40% off 4000

        $this->actingAs($driver)->post(route('driver.plan.switch'), ['plan' => 'weekly'])->assertRedirect();
        $this->assertTrue($driver->driverProfile->fresh()->weeklyPlanActive());
    }

    public function test_waitlist_lead_is_captured(): void
    {
        $this->post('/waitlist', ['email' => 'new@example.com', 'type' => 'driver_interest'])
            ->assertRedirect();
        $this->assertDatabaseHas('leads', ['email' => 'new@example.com', 'type' => 'driver_interest']);
    }
}
