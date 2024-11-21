<?php

namespace Workdo\Mailchimp\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mailchimp extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'module',
        'type',
        'action',
        'status',
        'permissions',
        'workspace_id',
        'list_id',
    ];
    
    protected static function newFactory()
    {
        return \Workdo\Mailchimp\Database\factories\MailchimpFactory::new();
    }
}