<?php

namespace Workdo\BackupRestore\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BackupRestoreLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_name',
        'type',
        'created_by',
    ];
}
