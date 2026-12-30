<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Corridor;
use App\Models\Payment;
use App\Models\Trip;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DriverController extends Controller
{
    public function __construct(private PricingService $pricing) {}

    public function dashboard()
    {
        $user = auth()->user();
        $weekGross = $user->earnings()->where('status', '!=', 'reversed')
            ->where('created_at', '>=', now()->startOfWeek())->sum('gross_amount');
        return view('driver.dashboard', [
            'profile' => $user->driverProfile,
            'upcoming' => $user->tripsAsDriver()->with('corridor')
                ->where('status', 'scheduled')->where('departure_at', '>', now())
                ->orderBy('departure_at')->take(5)->get(),
            'weekGross' => $weekGross,
            'weekNet' => $user->earnings()->where('status', '!=', 'reversed')
                ->where('created_at', '>=', now()->startOfWeek())->sum('net_amount'),
            'totalNet' => $user->earnings()->whereIn('status', ['available', 'paid_out'])->sum('net_amount'),
            'comparison' => $this->pricing->planComparison((int) $weekGross),
            'pricing' => $this->pricing,
        ]);
    }

    public function createTrip()
    {
        return view('driver.trip-create', ['corridors' => Corridor::active()->get(), 'pricing' => $this->pricing]);
    }

    public function storeTrip(Request $request)
    {
        $user = auth()->user();
        if (! $user->isVerified() || ! $user->driverProfile?->is_approved) {
            return redirect()->route('account.verification')
                ->with('error', 'Complete identity verification and driver approval before publishing trips.');
        }
        $data = $request->validate([
            'corridor_id' => ['required', 'exists:corridors,id'],
            'departure_at' => ['required', 'date', 'after:now'],
            'pickup_point' => ['required', 'string', 'max:160'],
            'dropoff_point' => ['required', 'string', 'max:160'],
            'seats_total' => ['required', 'integer', 'min:1', 'max:4'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $corridor = Corridor::findOrFail($data['corridor_id']);
        $trip = Trip::create($data + [
            'driver_id' => $user->id,
            'solo_fare' => $corridor->solo_fare,
            'price_per_seat' => $this->pricing->seatPrice($corridor),
            'status' => 'scheduled',
        ]);

        return redirect()->route('driver.trips')
            ->with('success', 'Trip published at ₦'.number_format($trip->price_per_seat).' per seat. Verified riders can now book.');
    }

    public function trips()
    {
        return view('driver.trips', [
            'trips' => auth()->user()->tripsAsDriver()->with('corridor')
                ->withCount('bookings')->orderByDesc('departure_at')->paginate(12),
        ]);
    }

    public function updateTripStatus(Request $request, Trip $trip)
    {
        abort_unless($trip->driver_id === auth()->id(), 403);
        $data = $request->validate(['status' => ['required', 'in:boarding,in_progress,completed,cancelled']]);
        $trip->update($data);

        if ($data['status'] === 'completed') {
            $trip->bookings()->where('status', 'confirmed')->update(['status' => 'completed']);
            auth()->user()->driverProfile?->increment('trips_completed');
        }
        if ($data['status'] === 'cancelled') {
            $trip->bookings()->where('status', 'confirmed')->update(['status' => 'cancelled']);
        }

        return back()->with('success', 'Trip marked as '.str_replace('_', ' ', $data['status']).'.');
    }

    public function bookings()
    {
        return view('driver.bookings', [
            'bookings' => Booking::whereHas('trip', fn ($q) => $q->where('driver_id', auth()->id()))
                ->with(['trip.corridor', 'rider', 'payment'])->latest()->paginate(15),
        ]);
    }

    public function earnings()
    {
        $user = auth()->user();
        return view('driver.earnings', [
            'earnings' => $user->earnings()->with('booking.trip.corridor')->latest()->paginate(15),
            'available' => $user->earnings()->where('status', 'available')->sum('net_amount'),
            'pending' => $user->earnings()->where('status', 'pending')->sum('net_amount'),
            'commissionPaid' => $user->earnings()->where('status', '!=', 'reversed')->sum('commission_amount'),
            'pricing' => $this->pricing,
        ]);
    }

    public function plan()
    {
        $user = auth()->user();
        $weekGross = (int) $user->earnings()->where('status', '!=', 'reversed')
            ->where('created_at', '>=', now()->startOfWeek())->sum('gross_amount');
        return view('driver.plan', [
            'profile' => $user->driverProfile,
            'comparison' => $this->pricing->planComparison(max($weekGross, 150000)),
            'weekGross' => $weekGross,
            'pricing' => $this->pricing,
        ]);
    }

    public function switchPlan(Request $request)
    {
        $data = $request->validate(['plan' => ['required', 'in:commission,weekly']]);
        $profile = auth()->user()->driverProfile;

        if ($data['plan'] === 'weekly') {
            // Simulated checkout — swap for Paystack/Flutterwave verification here.
            Payment::create([
                'user_id' => auth()->id(),
                'reference' => 'WEEK-'.strtoupper(Str::random(10)),
                'amount' => $this->pricing->weeklyFee(),
                'method' => 'weekly_plan',
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            $profile->update([
                'plan' => 'weekly',
                'weekly_plan_until' => now()->addWeek(),
            ]);
            return back()->with('success', 'Weekly plan active: ₦'.number_format($this->pricing->weeklyFee()).' paid, 0% commission until '.$profile->weekly_plan_until->format('d M Y').'.');
        }

        $profile->update(['plan' => 'commission', 'weekly_plan_until' => null]);
        return back()->with('success', 'You are on the '.$this->pricing->commissionRate().'% commission plan.');
    }

    public function vehicle()
    {
        return view('driver.vehicle', ['profile' => auth()->user()->driverProfile]);
    }

    public function updateVehicle(Request $request)
    {
        $data = $request->validate([
            'vehicle_make' => ['nullable', 'string', 'max:60'],
            'vehicle_model' => ['nullable', 'string', 'max:60'],
            'vehicle_color' => ['nullable', 'string', 'max:40'],
            'plate_number' => ['nullable', 'string', 'max:20'],
            'license_number' => ['nullable', 'string', 'max:40'],
        ]);
        auth()->user()->driverProfile->update($data);
        return back()->with('success', 'Vehicle details saved.');
    }
}
