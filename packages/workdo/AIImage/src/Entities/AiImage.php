<?php

namespace Workdo\AIImage\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AiImage extends Model
{
    use HasFactory;

    protected $table = 'ai_images';
    protected $fillable = [
        'name',
        'description',
        'image',
        'resolution',
        'workspace',
        'created_by',
    ];
}
