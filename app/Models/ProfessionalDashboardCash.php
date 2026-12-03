<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDashboardCash extends Model
{
    protected $table = 'b0611_cash';

    protected $fillable = ['money_title', 'tax_amount', 'paid_amount', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
