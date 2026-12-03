<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDashboardRecord extends Model
{
    protected $table = 'b0611_record';

    protected $fillable = ['matter_code', 'client_name', 'handler_name', 'tax_amount', 'approved_flag', 'sequence_no'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
