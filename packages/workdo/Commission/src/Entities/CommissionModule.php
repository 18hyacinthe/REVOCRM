<?php

namespace Workdo\Commission\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CommissionModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'module',
        'submodule'
    ];

}
