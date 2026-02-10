<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaign';
    protected $fillable = ['campaign_name', 'start_date', 'end_date', 'campaign_message', 'status'];
}