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
    Schema::create('incidents', function (Blueprint $table) {
        $table->id();
        $table->string('incident_code', 50)->unique();
        $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
        $table->string('title');
        $table->string('category', 100);
        $table->text('description');
        $table->string('image_path')->nullable();
        $table->string('technician_name', 150)->nullable();
        $table->enum('status', ['pending', 'processing', 'completed', 'closed'])->default('pending');
        $table->tinyInteger('rating')->nullable();
        $table->text('feedback')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
