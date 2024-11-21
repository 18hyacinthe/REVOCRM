<?php

namespace Workdo\Mailchimp\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class MailchimpDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(PermissionTableSeeder::class);

        $data = [
            [
                'notification' => 'New User',
                'permission'   => 'user create',
                'module'       => 'general',
            ],
            [
                'notification' => 'New Customer',
                'permission'   => 'customer create',
                'module'       => 'Account',
            ],
            [
                'notification' => 'New Vendor',
                'permission'   => 'vendor create',
                'module'       => 'Account',
            ],
            [
                'notification' => 'New Employee',
                'permission'   => 'employee create',
                'module'       => 'Hrm',
            ],
            [
                'notification' => 'New Lead',
                'permission'   => 'lead create',
                'module'       => 'Lead',
            ],
            [
                'notification' => 'Lead Additional Email',
                'permission'   => 'lead show',
                'module'       => 'Lead',
            ],
            [
                'notification' => 'Deal Additional Email',
                'permission'   => 'lead show',
                'module'       => 'Lead',
            ],
            [
                'notification' => 'New Account',
                'permission'   => 'salesaccount create',
                'module'       => 'Sales',
            ],
            [
                'notification' => 'New Contact',
                'permission'   => 'contact create',
                'module'       => 'Sales',
            ],
            [
                'notification' => 'New Ticket',
                'permission'   => 'ticket create',
                'module'       => 'SupportTicket',
            ],

        ];

        foreach ($data as $item) {
            $ntfy = \Workdo\Mailchimp\Entities\Mailchimp::where('action', $item['notification'])->where('type', 'mailchimp')->where('module', $item['module'])
                ->first();

            if (!$ntfy) {
                $new = new \Workdo\Mailchimp\Entities\Mailchimp();
                $new->action = $item['notification'];
                $new->permissions = $item['permission'];
                $new->module = $item['module'];
                $new->type = 'mailchimp';
                $new->save();
            }
        }

        if (module_is_active('LandingPage')) {
            $this->call(MarketPlaceSeederTableSeeder::class);
        }
    }
}