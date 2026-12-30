<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Corridor;
use App\Models\DriverProfile;
use App\Models\Earning;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\SupportTicket;
use App\Models\Trip;
use App\Models\User;
use App\Models\Verification;
use App\Services\PricingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pricing = app(PricingService::class);

        foreach (['commission_rate' => 8, 'weekly_fee' => 9900, 'shared_discount_max' => 40] as $k => $v) {
            Setting::setValue($k, $v);
        }

        $admin = User::updateOrCreate(['email' => 'admin@sasco.ng'], [
            'name' => 'Sasco Admin', 'password' => Hash::make('password'),
            'role' => 'admin', 'phone' => '08030000001', 'verification_status' => 'verified',
        ]);

        $corridors = collect([
            ['Kubwa → Berger/Wuse', 'Kubwa / Dutse', 'Berger / Wuse / Central', 22, 4500, '6:30–9:30 AM · 4:00–7:30 PM', 'Pilot corridor. Long, predictable commute with concentrated destinations — ideal for shared matching.'],
            ['Lugbe → Garki/Central', 'Lugbe / Galadimawa', 'Garki / Central Area', 18, 4000, '6:30–9:00 AM · 4:30–7:30 PM', 'Estate-heavy origin, office-heavy destination. Strong repeat commuter demand.'],
            ['Nyanya → Area 1/Wuse', 'Nyanya / Karu / Mararaba', 'Area 1 / Wuse', 16, 3500, '6:00–9:00 AM · 4:00–8:00 PM', 'Highest-volume corridor in Abuja. Price-sensitive riders, perfect for shared savings.'],
            ['Airport Road → Central', 'Airport Road / Kuje turn', 'Central Area / Garki', 28, 6000, '6:00–9:00 AM · 5:00–8:00 PM', 'Long-distance commuters who feel solo fares most.'],
            ['Gwarinpa → Maitama/Wuse', 'Gwarinpa', 'Maitama / Wuse', 12, 3500, '7:00–9:30 AM · 4:30–7:00 PM', 'Affluent estate to business districts; strong willingness to pay for verified rides.'],
            ['Mpape → Wuse/Berger', 'Mpape', 'Wuse / Berger', 10, 3000, '6:30–9:00 AM · 4:00–7:00 PM', 'Short, dense route with heavy daily movement.'],
        ])->map(fn ($c) => Corridor::updateOrCreate(['name' => $c[0]], [
            'origin' => $c[1], 'destination' => $c[2], 'city' => 'Abuja',
            'distance_km' => $c[3], 'solo_fare' => $c[4], 'peak_window' => $c[5],
            'description' => $c[6], 'is_active' => true,
        ]));

        $drivers = collect([
            ['driver@sasco.ng', 'Musa Ibrahim', 'Toyota', 'Corolla', 'Silver', 'ABC-123DE', 'commission'],
            ['fatima.driver@sasco.ng', 'Fatima Bello', 'Honda', 'Civic', 'Black', 'KJA-456FG', 'weekly'],
            ['emeka.driver@sasco.ng', 'Emeka Okafor', 'Toyota', 'Camry', 'White', 'ABJ-789HI', 'commission'],
        ])->map(function ($d) {
            $user = User::updateOrCreate(['email' => $d[0]], [
                'name' => $d[1], 'password' => Hash::make('password'), 'role' => 'driver',
                'phone' => '0803'.rand(1000000, 9999999), 'verification_status' => 'verified',
            ]);
            DriverProfile::updateOrCreate(['user_id' => $user->id], [
                'vehicle_make' => $d[2], 'vehicle_model' => $d[3], 'vehicle_color' => $d[4],
                'plate_number' => $d[5], 'license_number' => 'LIC-'.strtoupper(Str::random(6)),
                'plan' => $d[6], 'weekly_plan_until' => $d[6] === 'weekly' ? now()->addDays(5) : null,
                'is_approved' => true, 'rating' => 4.8, 'trips_completed' => rand(20, 90),
            ]);
            return $user;
        });

        $riders = collect([
            ['rider@sasco.ng', 'Aisha Abdullahi'],
            ['tunde.rider@sasco.ng', 'Tunde Adeyemi'],
            ['ngozi.rider@sasco.ng', 'Ngozi Eze'],
            ['sani.rider@sasco.ng', 'Sani Mohammed'],
        ])->map(fn ($r) => User::updateOrCreate(['email' => $r[0]], [
            'name' => $r[1], 'password' => Hash::make('password'), 'role' => 'rider',
            'phone' => '0805'.rand(1000000, 9999999), 'verification_status' => 'verified',
        ]));

        // Upcoming trips across the next 3 days, peak windows.
        $trips = collect();
        foreach ($corridors as $i => $corridor) {
            foreach ([1, 2] as $day) {
                $driver = $drivers[$i % $drivers->count()];
                $trips->push(Trip::create([
                    'driver_id' => $driver->id,
                    'corridor_id' => $corridor->id,
                    'departure_at' => now()->addDays($day)->setTime($day === 1 ? 6 : 17, [45, 15, 30][$i % 3]),
                    'pickup_point' => $corridor->origin.' main junction',
                    'dropoff_point' => $corridor->destination,
                    'seats_total' => 3,
                    'seats_booked' => 0,
                    'solo_fare' => $corridor->solo_fare,
                    'price_per_seat' => $pricing->seatPrice($corridor),
                    'status' => 'scheduled',
                    'notes' => 'AC on. One small bag per rider please.',
                ]));
            }
        }

        // Sample bookings so every dashboard is alive on first login.
        foreach ($trips->take(6) as $i => $trip) {
            $rider = $riders[$i % $riders->count()];
            $total = $trip->price_per_seat;
            $commission = $pricing->commission($total, $trip->driver->driverProfile);
            $booking = Booking::create([
                'trip_id' => $trip->id, 'rider_id' => $rider->id,
                'reference' => 'SAS-'.strtoupper(Str::random(8)),
                'seats' => 1, 'pickup_point' => $trip->pickup_point,
                'total_amount' => $total, 'discount_percent' => 40,
                'commission_amount' => $commission,
                'driver_amount' => $total - $commission,
                'status' => 'confirmed',
            ]);
            $trip->increment('seats_booked');
            Payment::create([
                'booking_id' => $booking->id, 'user_id' => $rider->id,
                'reference' => 'PAY-'.strtoupper(Str::random(10)),
                'amount' => $total, 'method' => 'card',
                'status' => $i % 2 === 0 ? 'paid' : 'pending',
                'paid_at' => $i % 2 === 0 ? now() : null,
            ]);
            Earning::create([
                'driver_id' => $trip->driver_id, 'booking_id' => $booking->id,
                'gross_amount' => $total, 'commission_amount' => $commission,
                'net_amount' => $total - $commission,
                'status' => $i % 2 === 0 ? 'available' : 'pending',
            ]);
        }

        Verification::create([
            'user_id' => $riders->first()->id, 'type' => 'nin',
            'reference' => '••••4821', 'status' => 'approved',
        ]);

        Lead::create(['name' => 'Pilot Rider', 'email' => 'pilot.rider@example.com', 'type' => 'rider_interest', 'city' => 'Abuja', 'status' => 'new']);
        Lead::create(['name' => 'Pilot Driver', 'email' => 'pilot.driver@example.com', 'type' => 'driver_interest', 'city' => 'Abuja', 'message' => 'I drive Kubwa to Berger every morning.', 'status' => 'new']);

        SupportTicket::create([
            'user_id' => $riders->first()->id,
            'subject' => 'Pickup point question',
            'message' => 'Where exactly is the Kubwa pickup point?',
            'status' => 'open',
        ]);
    }
}
