<?php

namespace Workdo\Twilio\Database\Seeders;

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
        $data['product_main_heading'] = 'Twilio';
        $data['product_main_description'] = '<p>Chatting with customer support, receiving an appointment reminder, messaging your rideshare driver, getting a personalized coupon in your inbox, video conferencing with your doctor—all of those interactions have something in common: they’re powered by Twilio.</p>';
        $data['product_main_demo_link'] = '#';
        $data['product_main_demo_button_text'] = 'View Live Demo';
        $data['dedicated_theme_heading'] = '<h2>Twillio Management</h2>';
        $data['dedicated_theme_description'] = '<p>Adding users to your Organization, thereby making them managed users, means that you can supervise them centrally. They can be managed by an Organization Owner or Administrator, who will have full control over the user’s lifecycle and can delete users, change their name, assign them to accounts, reset their passwords — forcing them to create a new one — or require that they use two-factor authentication when signing in.</p>';
        $data['dedicated_theme_sections'] = '[{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"What Is Twilio?","dedicated_theme_section_description":"<p>Twilio is a cloud communication platform as a service (CPaaS). It helps software developers create customer experiences via building blocks—APIs. This makes the whole communication process easier. Twilio is trusted by over 200,000 active corporate customers, among which companies like Spotify, Twitter, Netflix, and Airbnb. It gained lots of popularity in 2020, due to the pandemic.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null}}},{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"What are the benefits of using Twillio?","dedicated_theme_section_description":"<p>Twilio Platform is a cloud-based communications development system that permits organizations to add several communication methods to their mobile and web channels. It helps developers produce inbuilt voice and video call, messaging, and authentication features in their custom applications.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null}}}]';
        $data['dedicated_theme_sections_heading'] = '';
        $data['screenshots'] = '[{"screenshots":"","screenshots_heading":"Twilio"},{"screenshots":"","screenshots_heading":"Twilio"},{"screenshots":"","screenshots_heading":"Twilio"},{"screenshots":"","screenshots_heading":"Twilio"},{"screenshots":"","screenshots_heading":"Twilio"}]';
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

        foreach($data as $key => $value){
            if(!MarketplacePageSetting::where('name', '=', $key)->where('module', '=', 'Twilio')->exists()){
                MarketplacePageSetting::updateOrCreate(
                [
                    'name' => $key,
                    'module' => 'Twilio'

                ],
                [
                    'value' => $value
                ]);
            }
        }
    }
}
