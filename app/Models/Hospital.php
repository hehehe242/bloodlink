<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hospital extends Model
{
    // Allows Laravel to safely write into these columns
    protected $fillable = ['name', 'barangay', 'contact_number'];

    /**
     * Relationship: One hospital has many blood stocks.
     */
    public function bloodStocks(): HasMany
    {
        return $this->hasMany(BloodStock::class);
    }
}