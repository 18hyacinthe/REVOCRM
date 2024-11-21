<?php

namespace Workdo\CMMS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Workdo\CMMS\Entities\ComponentsField;

class Component extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'thumbnail',
        'sku',
        'location_id',
        'parts_id',
        'created_by',
        'company_id',
        'is_active',
        'workspace'
    ];
    
    public function getLocation()
    {
        return $this->hasOne('Workdo\CMMS\Entities\Location', 'id', 'location_id');
    }
}
