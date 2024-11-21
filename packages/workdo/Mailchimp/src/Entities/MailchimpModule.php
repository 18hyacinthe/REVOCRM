<?php

namespace Workdo\Mailchimp\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailchimpModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'mailchimp_id',
        'status',
        'list_id',
        'workspace_id',
        'created_by',
    ];
    
    protected static function newFactory()
    {
        return \Workdo\Mailchimp\Database\factories\MailchimpModuleFactory::new();
    }
}