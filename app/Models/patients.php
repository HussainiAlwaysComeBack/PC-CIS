<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class patients extends Model
{   
    use HasFactory;
    protected $fillable = [
    'user_id',
    'name',
    'ic_number',
    'address',
    'phone_number',
    'allergies'
];
public function user()
{
    return $this->belongsTo(User::class);
}

public function queue_tickets()
    {
        // This is the missing link the error is screaming about
        return $this->hasMany(QueueTicket::class, 'patient_id');
    }

    public function prescriptions()
    {
        // This looks for 'patient_id' in the prescriptions table
        return $this->hasMany(prescriptions::class, 'patient_id');
    }


    /** @use HasFactory<\Database\Factories\PatientsFactory> */
    use HasFactory;
}
