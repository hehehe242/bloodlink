<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BloodStock extends Model
{
    // Allows Laravel to safely write into these columns
    protected $fillable = ['hospital_id', 'blood_type', 'bags_available'];

    /**
     * Relationship: This blood stock record belongs to a single hospital.
     */
    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }
}