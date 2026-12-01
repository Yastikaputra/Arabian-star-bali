<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category')->index(); // bali_full_day, nusa_penida, airport_transfer, daily_car_rental, multi_day
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('duration_en');
            $table->string('duration_ar');
            $table->unsignedInteger('duration_hours')->nullable();
            $table->text('destinations_en');
            $table->text('destinations_ar');
            $table->text('short_description_en')->nullable();
            $table->text('short_description_ar')->nullable();
            $table->longText('description_en');
            $table->longText('description_ar');
            $table->json('itinerary_en')->nullable();
            $table->json('itinerary_ar')->nullable();
            $table->json('included_en')->nullable();
            $table->json('included_ar')->nullable();
            $table->json('excluded_en')->nullable();
            $table->json('excluded_ar')->nullable();
            $table->json('notes_en')->nullable();
            $table->json('notes_ar')->nullable();
            $table->json('faq_en')->nullable();
            $table->json('faq_ar')->nullable();
            $table->json('pricing_tiers_en')->nullable();
            $table->json('pricing_tiers_ar')->nullable();
            $table->unsignedBigInteger('price_idr');
            $table->string('main_image');
            $table->json('gallery_images')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('category_en');
            $table->string('category_ar');
            $table->string('passenger_capacity_en');
            $table->string('passenger_capacity_ar');
            $table->string('luggage_capacity_en');
            $table->string('luggage_capacity_ar');
            $table->string('transmission_en');
            $table->string('transmission_ar');
            $table->json('facilities_en')->nullable();
            $table->json('facilities_ar')->nullable();
            $table->unsignedBigInteger('price_idr');
            $table->string('price_unit_en')->default('10 Hours');
            $table->string('price_unit_ar')->default('10 ساعات');
            $table->string('image');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('airport_transfer_zones', function (Blueprint $table) {
            $table->id();
            $table->string('area_en');
            $table->string('area_ar');
            $table->string('estimated_time_en');
            $table->string('estimated_time_ar');
            $table->unsignedBigInteger('price_idr');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('category')->index(); // bali_destinations, vehicles, travel_experiences
            $table->string('title_en');
            $table->string('title_ar');
            $table->text('caption_en')->nullable();
            $table->text('caption_ar')->nullable();
            $table->string('image');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('author_name')->nullable();
            $table->string('origin_country_en')->nullable();
            $table->string('origin_country_ar')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('content_en');
            $table->text('content_ar');
            $table->boolean('is_placeholder')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('locale', 5)->default('en');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('group')->default('general');
            $table->text('value_en')->nullable();
            $table->text('value_ar')->nullable();
            $table->string('type')->default('text');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_settings');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('airport_transfer_zones');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('tour_packages');
    }
};
