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
    Schema::create('queue_tickets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
        $table->string('token_number')->unique(); 
        $table->boolean('is_remote')->default(false); 
        $table->text('current_symptoms')->nullable();
        
        // Use string here immediately to avoid the 'Truncated' error later!
        $table->string('status')->default('waiting'); 

        $table->text('diagnosis')->nullable();
        $table->text('doctor_notes')->nullable();
        $table->timestamp('called_at')->nullable();
        $table->timestamp('completed_at')->nullable();
        $table->timestamps();
    });
}
public function down(): void
{
    Schema::table('queue_tickets', function (Blueprint $table) {
        // Revert back to enum if necessary
        $table->enum('status', ['waiting', 'calling', 'consulting', 'completed', 'cancelled'])->default('waiting')->change();
    });
}
};
