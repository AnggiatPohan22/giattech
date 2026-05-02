<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->text('short_description');
            $table->string('icon')->nullable(); // icon name atau path
            $table->decimal('price', 12, 2)->nullable(); // harga dasar
            $table->string('service_type'); // IT Support, IT Freelance, Web Development, OTA E-Commerce Villa
            $table->longText('features')->nullable(); // JSON array fitur
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->string('featured_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};