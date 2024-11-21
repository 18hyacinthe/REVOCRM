<?php

namespace Workdo\CMMS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Part extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'thumbnail',
        'number',
        'quantity',
        'price',
        'category',
        'supplier_id',
        'components_id',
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
}
