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
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->index();
            $table->string('email')->unique();
            $table->string('phone_number', 32)->unique();
            $table->string('vehicle_type', 30);
            $table->string('vehicle_plate_number', 20)->unique();
            $table->unsignedTinyInteger('level')->index();
            $table->string('service_area', 120);
            $table->date('joined_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['created_at', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
