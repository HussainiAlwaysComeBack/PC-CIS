<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // This allows the Controller to save data to these columns
    protected $fillable = ['key', 'value'];
}