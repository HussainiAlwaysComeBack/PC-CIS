<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\prescriptions;

class Medication extends Model
{
    /** @use HasFactory<\Database\Factories\MedicationFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'dosage_form',
        'strength', 
        'usage_instructions'
    ];
    public function prescriptions()
{
    // This tells Laravel: "One medication can be in many prescriptions"
    return $this->hasMany(prescriptions::class);
}
}
