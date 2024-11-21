<?php

namespace Workdo\CMMS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CmmsPos extends Model
{
    use HasFactory;

    protected $fillable = [
        'pos_id',
        'parts_id',
        'supplier_id',
        'user_id',
        'pos_date',
        'delivery_date',
        'budgets_id',
        'location_id',
        'created_by',
        'company_id',
        'workspace',
        'is_active',
    ];

    public function getLocation()
    {
        return $this->hasOne('Workdo\CMMS\Entities\Location', 'id', 'location_id');
    }

    public function items()
    {
        return $this->hasMany('Workdo\CMMS\Entities\CmmsPosPart', 'pos_id', 'id');
    }

    public function userName()
    {
        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }

    public function supplierName()
    {
        return $this->hasOne('Workdo\CMMS\Entities\Supplier', 'id', 'supplier_id');
    }
}
