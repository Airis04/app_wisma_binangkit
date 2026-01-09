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
        Schema::create('homestay_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homestay_id')->constrained()->onDelete('cascade');
            $table->string('key'); // bedrooms, bathrooms, sqft, etc.
            $table->string('value'); // 4, 2, 4000, etc.
            $table->string('icon')->nullable(); // Icon name for display
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homestay_details');
    }
};
