<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dabasi_listing_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('dabasi_listing_categories')->nullOnDelete();
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        DB::table('dabasi_listing_categories')->insert([
            ['name' => 'تجارة وتسوق', 'name_en' => 'Shopping', 'slug' => 'shopping', 'is_active' => true, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'مطاعم ومقاهي', 'name_en' => 'Restaurants and Cafes', 'slug' => 'restaurants-cafes', 'is_active' => true, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'صحة وصيدليات', 'name_en' => 'Health and Pharmacies', 'slug' => 'health-pharmacies', 'is_active' => true, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'سيارات وورش', 'name_en' => 'Automotive and Workshops', 'slug' => 'automotive-workshops', 'is_active' => true, 'sort_order' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'خدمات منزلية', 'name_en' => 'Home Services', 'slug' => 'home-services', 'is_active' => true, 'sort_order' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'تعليم وتدريب', 'name_en' => 'Education and Training', 'slug' => 'education-training', 'is_active' => true, 'sort_order' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'جمال وعناية', 'name_en' => 'Beauty and Care', 'slug' => 'beauty-care', 'is_active' => true, 'sort_order' => 7, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'خدمات مهنية', 'name_en' => 'Professional Services', 'slug' => 'professional-services', 'is_active' => true, 'sort_order' => 8, 'created_at' => $now, 'updated_at' => $now],
        ]);

        Schema::create('dabasi_business_listings', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('category_id')->constrained('dabasi_listing_categories')->restrictOnDelete();
            $table->unsignedInteger('owner_customer_id');
            $table->foreign('owner_customer_id')->references('id')->on('customers')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->char('country_code', 2)->index();
            $table->string('city')->index();
            $table->string('region')->nullable();
            $table->string('address')->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('whatsapp', 32)->nullable();
            $table->string('website')->nullable();
            $table->string('timezone', 64)->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->text('moderation_note')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['country_code', 'city', 'status']);
            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dabasi_business_listings');
        Schema::dropIfExists('dabasi_listing_categories');
    }
};
