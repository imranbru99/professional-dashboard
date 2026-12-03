<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDashboardSupply extends Model
{
    protected $table = 'b0611_supply';

    protected $fillable = ['supplier_name', 'preferred', 'contact_name', 'min_order', 'warehouse_name', 'supply_note'];

    protected $casts = ['preferred' => 'boolean'];
}
