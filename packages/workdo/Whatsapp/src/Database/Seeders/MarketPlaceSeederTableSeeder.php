<?php

namespace Workdo\Whatsapp\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Workdo\LandingPage\Entities\MarketplacePageSetting;


class MarketPlaceSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $data['product_main_banner'] = '';
        $data['product_main_status'] = 'on';
        $data['product_main_heading'] = 'Whatsapp';
        $data['product_main_description'] = '<p>Whatsapp is an instant messaging tool that allows you to send and receive messages from your contacts. </p>';
        $data['product_main_demo_link'] = '#';
        $data['product_main_demo_button_text'] = 'View Live Demo';
        $data['dedicated_theme_heading'] = '<h2>More<b> Effective</b> With Whatsapp Notification</h2>';
        $data['dedicated_theme_description'] = '<p>Whatsapp channels are a wonderful tool, especially if you have a digital venture.</p>';
        $data['dedicated_theme_sections'] = '[{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"End-to-End Encryption","dedicated_theme_section_description":"<p>Whatsapp is known for its end-to-end encryption, to the point that many specialists recommend it when talking about sensitive topics.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null}}},{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"Security","dedicated_theme_section_description":"<p>At WhatsApp, we believe that your messages should be as private and secure as an in-person conversation. Protecting your personal messages with default end-to-end encryption is the foundation of that security, and we`ll never stop building new features to give you extra layers of privacy, and more control over your messages.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null}}}]';
        $data['dedicated_theme_sections_heading'] = '';
        $data['screenshots'] = '[{"screenshots":"","screenshots_heading":"Whatsapp"},{"screenshots":"","screenshots_heading":"Whatsapp"},{"screenshots":"","screenshots_heading":"Whatsapp"},{"screenshots":"","screenshots_heading":"Whatsapp"},{"screenshots":"","screenshots_heading":"Whatsapp"}]';
        $data['addon_heading'] = '<h2>Why choose dedicated modules<b> for Your Business?</b></h2>';
        $data['addon_description'] = '<p>With Dash, you can conveniently manage all your business functions from a single location.</p>';
        $data['addon_section_status'] = 'on';
        $data['whychoose_heading'] = 'Why choose dedicated modulesfor Your Business?';
        $data['whychoose_description'] = '<p>With Dash, you can conveniently manage all your business functions from a single location.</p>';
        $data['pricing_plan_heading'] = 'Empower Your Workforce with DASH';
        $data['pricing_plan_description'] = '<p>Access over Premium Add-ons for Accounting, HR, Payments, Leads, Communication, Management, and more, all in one place!</p>';
        $data['pricing_plan_demo_link'] = '#';
        $data['pricing_plan_demo_button_text'] = 'View Live Demo';
        $data['pricing_plan_text'] = '{"1":{"title":"Pay-as-you-go"},"2":{"title":"Unlimited installation"},"3":{"title":"Secure cloud storage"}}';
        $data['whychoose_sections_status'] = 'on';
        $data['dedicated_theme_section_status'] = 'on';

        foreach ($data as $key => $value) {
            if (!MarketplacePageSetting::where('name', '=', $key)->where('module', '=', 'Whatsapp')->exists()) {
                MarketplacePageSetting::updateOrCreate(
                    [
                        'name' => $key,
                        'module' => 'Whatsapp'

                    ],
                    [
                        'value' => $value
                    ]
                );
            }
        }
    }
}
