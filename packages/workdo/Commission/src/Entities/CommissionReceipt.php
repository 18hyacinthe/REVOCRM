<?php

namespace Workdo\Commission\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CommissionReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'commission_str',
        'commissionplan_id',
        'agent',
        'amount',
        'workspace',
        'created_by'
    ];

    public static $status = [
        'Unpaid',
        'Paid'
    ];

    public function agentUser()
    {
        return $this->belongsTo(User::class, 'agent', 'id');
    }

    public function commissionModule()
    {
        return $this->belongsTo(CommissionModule::class, 'commission_str', 'id');
    }

    public function CommissionPlan()
    {
        return $this->belongsTo(CommissionPlan::class, 'commissionplan_id', 'id');
    }
}
