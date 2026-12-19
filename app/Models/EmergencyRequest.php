<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyRequest extends Model
{
    use HasFactory;

    // 🚀 This tells Laravel: "It is safe to save these exact fields from the Android app"
    protected $fillable = [
        'patient_name',
        'blood_type',
        'units_needed',
        'priority',
        'hospital_name',
        'delivery_address',
        'status'
    ];
}