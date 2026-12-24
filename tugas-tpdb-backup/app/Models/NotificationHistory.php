<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationHistory extends Model
{
    protected $table = 'notification_history';

    protected $guarded = [];

    protected $casts = ['read_at' => 'datetime'];
}
