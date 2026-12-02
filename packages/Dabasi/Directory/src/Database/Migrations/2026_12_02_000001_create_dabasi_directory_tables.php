<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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

        Schema::create('dabasi_business_listings', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('category_id')->constrained('dabasi_listing_categories')->restrictOnDelete();
            $table->foreignId('owner_customer_id')->constrained('customers')->cascadeOnDelete();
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
