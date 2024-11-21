<?php

namespace Workdo\CMMS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact',
        'email',
        'phone',
        'address',
        'components_id',
        'parts_id',
        'image',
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
