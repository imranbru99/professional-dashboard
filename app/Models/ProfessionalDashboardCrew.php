<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDashboardCrew extends Model
{
    protected $table = 'b0611_crew';

    protected $fillable = ['crew_name', 'hours_week', 'active_crew', 'station_name', 'skill_name', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
