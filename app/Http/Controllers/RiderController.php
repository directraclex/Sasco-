<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Corridor;
use App\Models\Earning;
use App\Models\Payment;
use App\Models\Review;
use App\Models\RideRequest;
use App\Models\Trip;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RiderController extends Controller
{
    public function __construct(private PricingService $pricing) {}

    public function dashboard()
    {
        $user = auth()->user();
        return view('rider.dashboard', [
            'upcoming' => $user->bookings()->with('trip.corridor', 'trip.driver')
                ->where('status', 'confirmed')->latest()->take(5)->get(),
            'totalBookings' => $user->bookings()->count(),
            'totalSaved' => $user->bookings()->where('status', '!=', 'cancelled')
                ->get()->sum(fn ($b) => $b->trip ? (int) round($b->trip->solo_fare * $b->seats - $b->total_amount) : 0),
            'openRequests' => $user->rideRequests()->where('status', 'open')->count(),
            'trips' => Trip::bookable()->with(['corridor', 'driver'])->orderBy('departure_at')->take(3)->get(),
        ]);
    }

    public function trips(Request $request)
    {
        $query = Trip::bookable()->with(['corridor', 'driver.driverProfile'])->orderBy('departure_at');
        if ($request->filled('corridor_id')) {
            $query->where('corridor_id', $request->integer('corridor_id'));
        }
        if ($request->filled('date')) {
            $query->whereDate('departure_at', $request->date('date'));
        }
        return view('rider.trips', [
            'trips' => $query->paginate(12)->withQueryString(),
            'corridors' => Corridor::active()->get(),
        ]);
    }

    public function book(Request $request, Trip $trip)
    {
        $data = $request->validate([
            'seats' => ['required', 'integer', 'min:1', 'max:3'],
            'pickup_point' => ['nullable', 'string', 'max:160'],
            'payment_method' => ['required', 'in:card,transfer,wallet,cash'],
        ]);

        if (! auth()->user()->isVerified()) {
            return redirect()->route('account.verification')
                ->with('error', 'Verify your identity before booking — it is how Sasco keeps every car safe.');
        }

        $booking = DB::transaction(function () use ($data, $trip) {
            $trip = Trip::whereKey($trip->id)->lockForUpdate()->firstOrFail();
            abort_unless($trip->status === 'scheduled' && $trip->departure_at->isFuture(), 422, 'This trip is no longer bookable.');
            abort_if($trip->seatsLeft() < $data['seats'], 422, 'Not enough seats left on this trip.');

            $total = $trip->price_per_seat * $data['seats'];
            $commission = $this->pricing->commission($total, $trip->driver->driverProfile);
            $discount = $trip->solo_fare > 0
                ? (int) round((1 - $trip->price_per_seat / $trip->solo_fare) * 100) : 0;

            $booking = Booking::create([
                'trip_id' => $trip->id,
                'rider_id' => auth()->id(),
                'reference' => 'SAS-'.strtoupper(Str::random(8)),
                'seats' => $data['seats'],
                'pickup_point' => $data['pickup_point'] ?? $trip->pickup_point,
                'total_amount' => $total,
                'discount_percent' => $discount,
                'commission_amount' => $commission,
                'driver_amount' => $total - $commission,
                'status' => 'confirmed',
            ]);

            $trip->increment('seats_booked', $data['seats']);

            Payment::create([
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'reference' => 'PAY-'.strtoupper(Str::random(10)),
                'amount' => $total,
                'method' => $data['payment_method'],
                'status' => 'pending',
            ]);

            Earning::create([
                'driver_id' => $trip->driver_id,
                'booking_id' => $booking->id,
                'gross_amount' => $total,
                'commission_amount' => $commission,
                'net_amount' => $total - $commission,
                'status' => 'pending',
            ]);

            return $booking;
        });

        return redirect()->route('rider.bookings')
            ->with('success', "Seat booked ({$booking->reference}). Pay now to lock it in — you saved {$booking->discount_percent}% vs solo.");
    }

    public function bookings()
    {
        return view('rider.bookings', [
            'bookings' => auth()->user()->bookings()
                ->with(['trip.corridor', 'trip.driver', 'payment', 'review'])
                ->latest()->paginate(10),
        ]);
    }

    public function cancelBooking(Booking $booking)
    {
        abort_unless($booking->rider_id === auth()->id(), 403);
        abort_unless($booking->status === 'confirmed', 422, 'Only confirmed bookings can be cancelled.');

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            $booking->trip->decrement('seats_booked', $booking->seats);
            $booking->payment?->update([
                'status' => $booking->payment->status === 'paid' ? 'refunded' : 'failed',
            ]);
            $booking->earning?->update(['status' => 'reversed']);
        });

        return back()->with('success', 'Booking cancelled. Any payment will be refunded.');
    }

    public function payBooking(Request $request, Booking $booking)
    {
        abort_unless($booking->rider_id === auth()->id(), 403);
        $payment = $booking->payment;
        abort_unless($payment && $payment->status === 'pending', 422, 'No pending payment for this booking.');

        // Simulated checkout — swap for Paystack/Flutterwave verification here.
        $payment->update(['status' => 'paid', 'paid_at' => now()]);
        $booking->earning?->update(['status' => 'available']);

        return back()->with('success', 'Payment confirmed (demo checkout). Your seat is locked in.');
    }

    public function review(Request $request, Booking $booking)
    {
        abort_unless($booking->rider_id === auth()->id(), 403);
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);
        Review::updateOrCreate(
            ['booking_id' => $booking->id],
            $data + ['rider_id' => auth()->id(), 'driver_id' => $booking->trip->driver_id]
        );
        $avg = Review::where('driver_id', $booking->trip->driver_id)->avg('rating');
        $booking->trip->driver->driverProfile?->update(['rating' => round($avg, 1)]);

        return back()->with('success', 'Thanks for rating your driver.');
    }

    public function requestForm()
    {
        return view('rider.request', [
            'corridors' => Corridor::active()->get(),
            'requests' => auth()->user()->rideRequests()->with('corridor')->latest()->take(10)->get(),
            'pricing' => $this->pricing,
        ]);
    }

    public function storeRequest(Request $request)
    {
        $data = $request->validate([
            'corridor_id' => ['nullable', 'exists:corridors,id'],
            'pickup' => ['required', 'string', 'max:160'],
            'dropoff' => ['required', 'string', 'max:160'],
            'desired_at' => ['required', 'date', 'after:now'],
            'seats' => ['required', 'integer', 'min:1', 'max:3'],
            'shared' => ['nullable', 'boolean'],
        ]);
        $corridor = isset($data['corridor_id']) ? Corridor::find($data['corridor_id']) : null;
        $solo = $corridor?->solo_fare ?? 4500;
        $shared = $request->boolean('shared', true);
        $fare = $shared ? $this->pricing->sharedFare($solo, 3) : $solo;

        RideRequest::create($data + [
            'rider_id' => auth()->id(),
            'shared' => $shared,
            'estimated_fare' => $fare * $data['seats'],
            'status' => 'open',
        ]);

        return back()->with('success', 'Ride request posted. Drivers on your route can now match you.');
    }

    public function payments()
    {
        return view('rider.payments', [
            'payments' => auth()->user()->payments()->with('booking.trip.corridor')->latest()->paginate(15),
        ]);
    }
}
