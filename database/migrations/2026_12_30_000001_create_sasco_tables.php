<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable();
            $table->string('role')->default('rider')->index(); // admin|rider|driver
            $table->string('verification_status')->default('unverified'); // unverified|pending|verified|rejected
            $table->boolean('is_active')->default(true);
            $table->string('city')->default('Abuja');
        });

        Schema::create('driver_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_color')->nullable();
            $table->string('plate_number')->nullable();
            $table->string('license_number')->nullable();
            $table->string('plan')->default('commission'); // commission|weekly
            $table->timestamp('weekly_plan_until')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->unsignedInteger('trips_completed')->default(0);
            $table->timestamps();
        });

        Schema::create('corridors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('origin');
            $table->string('destination');
            $table->string('city')->default('Abuja');
            $table->decimal('distance_km', 6, 1)->default(0);
            $table->unsignedInteger('solo_fare'); // naira
            $table->string('peak_window')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('corridor_id')->constrained()->cascadeOnDelete();
            $table->timestamp('departure_at');
            $table->string('pickup_point');
            $table->string('dropoff_point');
            $table->unsignedTinyInteger('seats_total')->default(3);
            $table->unsignedTinyInteger('seats_booked')->default(0);
            $table->unsignedInteger('solo_fare');
            $table->unsignedInteger('price_per_seat');
            $table->string('status')->default('scheduled')->index(); // scheduled|boarding|in_progress|completed|cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rider_id')->constrained('users')->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->unsignedTinyInteger('seats')->default(1);
            $table->string('pickup_point')->nullable();
            $table->unsignedInteger('total_amount');
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->unsignedInteger('commission_amount')->default(0);
            $table->unsignedInteger('driver_amount')->default(0);
            $table->string('status')->default('confirmed')->index(); // confirmed|cancelled|completed|no_show
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->unsignedInteger('amount');
            $table->string('method')->default('card'); // card|transfer|wallet|cash|weekly_plan
            $table->string('status')->default('pending')->index(); // pending|paid|failed|refunded
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('earnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('gross_amount');
            $table->unsignedInteger('commission_amount')->default(0);
            $table->unsignedInteger('net_amount');
            $table->string('status')->default('pending'); // pending|available|paid_out|reversed
            $table->timestamps();
        });

        Schema::create('verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // nin|drivers_license|selfie|vehicle_papers
            $table->string('reference')->nullable(); // masked reference only, never full NIN
            $table->string('document_path')->nullable();
            $table->string('status')->default('pending')->index(); // pending|approved|rejected
            $table->text('reviewer_note')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('rider_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        Schema::create('ride_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rider_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('corridor_id')->nullable()->constrained()->nullOnDelete();
            $table->string('pickup');
            $table->string('dropoff');
            $table->timestamp('desired_at');
            $table->unsignedTinyInteger('seats')->default(1);
            $table->boolean('shared')->default(true);
            $table->unsignedInteger('estimated_fare')->default(0);
            $table->string('status')->default('open')->index(); // open|matched|cancelled|expired
            $table->timestamps();
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject');
            $table->text('message');
            $table->text('admin_reply')->nullable();
            $table->string('status')->default('open'); // open|answered|closed
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('type')->default('waitlist'); // waitlist|contact|driver_interest|rider_interest
            $table->string('city')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('new'); // new|contacted|converted|closed
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings','leads','support_tickets','ride_requests','reviews','verifications','earnings','payments','bookings','trips','corridors','driver_profiles'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone','role','verification_status','is_active','city']);
        });
    }
};
