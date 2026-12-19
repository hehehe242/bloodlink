<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DispatchRequest extends Model
{
    use HasFactory;

    // Allow these fields to be saved from the Android App
    protected $fillable = [
        'hospital_id', 
        'user_id', 
        'blood_type', 
        'quantity', 
        'status'
    ];

    /**
     * Relationship: This request goes to a specific hospital.
     */
    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    /**
     * Relationship: This request was made by a specific user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}