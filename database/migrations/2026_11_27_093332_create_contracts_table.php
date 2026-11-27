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
    Schema::create('contracts', function (Blueprint $table) {
        $table->id();
        $table->string('contract_code', 50)->unique();
        $table->foreignId('tenant_id')->constrained('tenants')->onDelete('restrict');
        $table->foreignId('space_id')->constrained('office_spaces')->onDelete('restrict');
        $table->date('start_date');
        $table->date('end_date');
        $table->decimal('rental_price', 15, 2);
        $table->decimal('deposit_amount', 15, 2);
        $table->enum('status', ['active', 'expired', 'terminated'])->default('active');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
