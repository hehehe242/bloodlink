<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * This tells Laravel it is explicitly allowed to write into these columns.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',   // Added
        'middle_name',  // Added
        'last_name',    // Added
        'suffix',       // Added
        'gender',       // Added
        'email',
        'password',
        'blood_type', 
        'barangay',   
        'purok',        // Added
        'contact_number', // ◄-- ADDED CONTACT NUMBER HERE
        'role',         // Added
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // This automatically crypt-hashes incoming passwords cleanly
        ];
    }
}