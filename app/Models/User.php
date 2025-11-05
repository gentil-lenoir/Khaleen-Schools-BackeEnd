<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        // === PLAN ===
        'plan',
        'public_key',
        'secret_key',
        'payment_state',
        'password',

        'dns_index',

        'logo',

        // === SCHOOL INFO ===
        'name',
        'sigle',
        'devise',
        'levels',
        'type',
        'religion',
        'founding_year',

        // === CONTACT ===
        'email',
        'phone',
        'adress',
        'po_box',
        'city',
        'province',
        'country',

        // === STAFF ===
        'staff_students',
        'staff_teachers',
        'staff_admin',
        'staff_support',

        // === FINANCES ===
        'finance_budget',
        'finance_funding',

        // === SOCIALS ===
        'social_facebook',
        'social_youtube',
        'social_linkedin',
        'social_instagram',
        'social_other',

        // === TIMESTAMP JSON
        'json_timestamp',
    ];

    protected $casts = [
        'payment_state' => 'boolean',
        'staff_students' => 'integer',
        'staff_teachers' => 'integer',
        'json_timestamp' => 'datetime',
    ];
}
