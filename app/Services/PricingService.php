<?php

namespace App\Services;

use App\Models\Corridor;
use App\Models\DriverProfile;
use App\Models\Setting;

/**
 * Sasco's market-fit pricing engine.
 *
 * Drivers: 8% commission by default (vs ~15-20% incumbents), or switch to a
 * ₦9,900/week flat fee once demand is proven — break-even at ₦123,750/week gross.
 * Riders: shared same-route rides save 25% with 2 riders, up to 40% with 3+.
 * All values are admin-configurable via the settings table.
 */
class PricingService
{
    public function commissionRate(): float
    {
        return (float) Setting::getValue('commission_rate', 8);
    }

    public function weeklyFee(): int
    {
        return (int) Setting::getValue('weekly_fee', 9900);
    }

    public function maxSharedDiscount(): int
    {
        return (int) Setting::getValue('shared_discount_max', 40);
    }

    /** Discount % a rider gets based on how many people share the car. */
    public function sharedDiscountPercent(int $ridersSharing): int
    {
        return match (true) {
            $ridersSharing >= 3 => $this->maxSharedDiscount(),
            $ridersSharing === 2 => 25,
            default => 0,
        };
    }

    public function sharedFare(int $soloFare, int $ridersSharing = 3): int
    {
        $discount = $this->sharedDiscountPercent($ridersSharing);
        return (int) round($soloFare * (1 - $discount / 100));
    }

    /** Price per seat published on a shared trip (assumes a full-ish car). */
    public function seatPrice(Corridor $corridor): int
    {
        return $this->sharedFare($corridor->solo_fare, 3);
    }

    /** Commission Sasco takes from a booking. Zero while a weekly plan is active. */
    public function commission(int $amount, ?DriverProfile $profile): int
    {
        if ($profile && $profile->weeklyPlanActive()) {
            return 0;
        }
        return (int) round($amount * $this->commissionRate() / 100);
    }

    /** Weekly gross at which the flat fee beats commission. */
    public function weeklyBreakEven(): int
    {
        $rate = $this->commissionRate();
        return $rate > 0 ? (int) round($this->weeklyFee() / ($rate / 100)) : 0;
    }

    /** What a driver keeps under each plan, for the plan comparison screen. */
    public function planComparison(int $weeklyGross): array
    {
        return [
            'gross' => $weeklyGross,
            'commission_keep' => $weeklyGross - (int) round($weeklyGross * $this->commissionRate() / 100),
            'weekly_keep' => max($weeklyGross - $this->weeklyFee(), 0),
            'rival_20_keep' => (int) round($weeklyGross * 0.80),
            'break_even' => $this->weeklyBreakEven(),
            'recommended' => $weeklyGross >= $this->weeklyBreakEven() ? 'weekly' : 'commission',
        ];
    }
}
