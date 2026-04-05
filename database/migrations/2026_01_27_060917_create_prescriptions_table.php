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
       Schema::create('prescriptions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('patient_id')->constrained()->onDelete('cascade'); // CRITICAL
    $table->foreignId('queue_ticket_id')->nullable()->constrained()->onDelete('set null');
    $table->foreignId('medication_id')->constrained()->onDelete('cascade');
    $table->string('dosage'); 
    $table->string('frequency');
    $table->string('instructions')->nullable();
    $table->integer('duration_days')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
