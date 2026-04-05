<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QueueTicket extends Model
{
    /** @use HasFactory<\Database\Factories\QueueTicketFactory> */
    use HasFactory;

    // OBJECTIVE #1: Data Accuracy - Define what can be saved
    protected $fillable = [
        'patient_id',
        'token_number',
        'current_symptoms',
        'status',
        'is_remote'
    ];

    // RELATIONSHIP: Link to the Patient
    public function patient()
    {
        // Ensure 'patients' matches your actual Model class name (usually capitalized Patients)
        return $this->belongsTo(patients::class, 'patient_id');
    }
    public function prescriptions(): HasMany
    {
        // We use 'queue_ticket_id' because that is the column in your migration
        return $this->hasMany(prescriptions::class, 'queue_ticket_id');
    }
}