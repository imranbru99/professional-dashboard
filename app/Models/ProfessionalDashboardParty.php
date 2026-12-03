<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalDashboardParty extends Model
{
    protected $table = 'b0611_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'due_on', 'approved_flag', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
