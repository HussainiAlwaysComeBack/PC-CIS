<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class prescriptions extends Model
{
    protected $fillable = [
        'patient_id',
        'queue_ticket_id',
        'medication_id',
        'dosage',
        'frequency',
        'duration',
        'instructions'
    ];

    public function medication() {
    return $this->belongsTo(Medication::class, 'medication_id');
}
// app/Models/Prescription.php
public function patient() {
    return $this->belongsTo(patients::class, 'patient_id');
}

public function queueTicket() {
    return $this->belongsTo(QueueTicket::class, 'queue_ticket_id');
}
public function doctor()
{
    // If your doctor is a User with role 2
    return $this->belongsTo(User::class, 'doctor_id');
}

    /** @use HasFactory<\Database\Factories\PrescriptionsFactory> */
    use HasFactory;
}
