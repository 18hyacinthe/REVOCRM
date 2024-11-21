<?php

namespace Workdo\CinetPay\Database\Seeders;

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
        $module = 'CinetPay';

        $data['product_main_banner'] = '';
        $data['product_main_status'] = 'on';
        $data['product_main_heading'] = 'CinetPay';
        $data['product_main_description'] = '<p>With CinetPay Payment Gateway Integration, you can streamline your payment processing operations. Accept payments from customers using various methods, including credit/debit cards, mobile money, and bank transfers. Our integration ensures that transactions are processed quickly and efficiently, minimizing delays and enhancing customer satisfaction.</p>';
        $data['product_main_demo_link'] = '#';
        $data['product_main_demo_button_text'] = 'View Live Demo';
        $data['dedicated_theme_heading'] = '<h2>Integrate CinetPay Payment Gateway with Dash SaaS</h2>';
        $data['dedicated_theme_description'] = '<p>Unlock hassle-free transactions with CinetPay Payment Gateway integration in Dash SaaS. Enjoy smooth, secure, and reliable payment processing for your customers, ensuring a seamless checkout experience every time</p>';
        $data['dedicated_theme_sections'] = '[{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"Enhanced Security Measures","dedicated_theme_section_description":"<p>Security is paramount when it comes to handling online payments. Our integration with CinetPay incorporates robust security measures to protect sensitive customer data and prevent fraudulent activities. Rest assured that your customer\'s payment information is encrypted and safeguarded throughout the transaction process.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null}}},{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"Seamless Integration with Dash SaaS","dedicated_theme_section_description":"<p>Integrating CinetPay Payment Gateway with Dash SaaS is seamless and hassle-free. Our intuitive interface makes it easy to set up and configure your payment gateway settings, allowing you to start accepting payments in no time. Say goodbye to manual reconciliation and administrative headaches, and hello to streamlined payment processing.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null}}},{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"Real-Time Transaction Monitoring","dedicated_theme_section_description":"<p>Stay informed and in control with real-time transaction monitoring. Track payments as they occur, view transaction details, and reconcile payments effortlessly within the Dash SaaS dashboard. Our integration provides you with valuable insights into your payment activity, empowering you to make data-driven decisions to optimize your business performance.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null}}}]';
        $data['dedicated_theme_sections_heading'] = '';
        $data['screenshots'] = '[{"screenshots":"","screenshots_heading":"CinetPay"},{"screenshots":"","screenshots_heading":"CinetPay"},{"screenshots":"","screenshots_heading":"CinetPay"},{"screenshots":"","screenshots_heading":"CinetPay"},{"screenshots":"","screenshots_heading":"CinetPay"}]';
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
            if(!MarketplacePageSetting::where('name', '=', $key)->where('module', '=', $module)->exists()){
                MarketplacePageSetting::updateOrCreate(
                [
                    'name' => $key,
                    'module' => $module

                ],
                [
                    'value' => $value
                ]);
            }
        }
    }
}
