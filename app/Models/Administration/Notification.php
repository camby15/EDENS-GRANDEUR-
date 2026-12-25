<?php

namespace App\Models\Administration;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable=['data','type','notifiable','read_at'];
}
