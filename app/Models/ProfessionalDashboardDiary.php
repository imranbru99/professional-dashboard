<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDashboardDiary extends Model
{
    protected $table = 'b0611_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'minutes_spent', 'happened_on', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
