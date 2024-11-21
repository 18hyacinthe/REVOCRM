<?php

namespace Workdo\Mailchimp\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailchimpUtility extends Model
{
    use HasFactory;

    protected $fillable = [];

    protected static function newFactory()
    {
        return \Workdo\Mailchimp\Database\factories\MailchimpUtilityFactory::new();
    }

    public static function mailchimp_api_call()
    {
        try {
            $mailchimp     = new \MailchimpMarketing\ApiClient();
            $apikey        = company_setting('mailchimp_api_key');
            $datacenter    = substr($apikey, strpos($apikey, '-') + 1);
            $mailchimp->setConfig([
                'apiKey' => $apikey,
                'server' => $datacenter
            ]);
            $data = [
                'mailchimp' => $mailchimp,
                'api_key'   => $apikey,
            ];
        } catch (\Exception $e) {
            return $data = null;
        }

        return $data;
    }

}
