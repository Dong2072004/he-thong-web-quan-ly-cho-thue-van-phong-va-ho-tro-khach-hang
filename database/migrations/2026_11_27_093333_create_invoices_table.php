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
    Schema::create('invoices', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_code', 50)->unique();
        $table->foreignId('contract_id')->constrained('contracts')->onDelete('restrict');
        $table->string('billing_month', 7);
        $table->decimal('rent_amount', 15, 2);
        $table->decimal('service_amount', 15, 2);
        $table->decimal('old_debt', 15, 2)->default(0);
        $table->decimal('total_amount', 15, 2);
        $table->enum('payment_status', ['unpaid', 'paid', 'overdue'])->default('unpaid');
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
