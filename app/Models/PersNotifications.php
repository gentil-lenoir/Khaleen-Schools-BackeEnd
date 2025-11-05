<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersNotifications extends Model
{
    protected $fillable = [
        'title',
        'detail',
        'sender',
        'recevers'
    ];
}
