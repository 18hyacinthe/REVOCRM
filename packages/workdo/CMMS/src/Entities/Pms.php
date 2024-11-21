<?php

namespace Workdo\CMMS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pms extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location_id',
        'description',
        'parts_id',
        'tags',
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
