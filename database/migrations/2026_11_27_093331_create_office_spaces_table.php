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
    Schema::create('office_spaces', function (Blueprint $table) {
        $table->id();
        $table->foreignId('floor_id')->constrained('floors')->onDelete('cascade');
        $table->string('room_code', 50)->unique();
        $table->decimal('area', 10, 2);
        $table->decimal('base_price', 15, 2);
        $table->enum('status', ['available', 'rented', 'maintenance'])->default('available');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_spaces');
    }
};
