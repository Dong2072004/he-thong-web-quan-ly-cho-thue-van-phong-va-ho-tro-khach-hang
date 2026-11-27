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
    Schema::create('service_readings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('contract_id')->constrained('contracts')->onDelete('cascade');
        $table->string('billing_month', 7);
        $table->integer('old_electric');
        $table->integer('new_electric');
        $table->integer('old_water');
        $table->integer('new_water');
        $table->integer('parking_count')->default(0);
        $table->decimal('overtime_hours', 6, 2)->default(0);
        $table->timestamps();

        $table->unique(['contract_id', 'billing_month']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_readings');
    }
};
