<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'donor_name', 
        'hospital_name', 
        'hospital_id',   
        'appointment_date', 
        'status'
    ];

    
    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }
}