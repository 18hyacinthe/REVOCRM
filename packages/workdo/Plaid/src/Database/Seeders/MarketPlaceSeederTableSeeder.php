<?php

namespace Workdo\Plaid\Database\Seeders;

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
        $data['product_main_heading'] = 'Plaid';
        $data['product_main_description'] = '<p>Plaid is a financial technology company that provides a platform for connecting various financial institutions with applications and services. It offers a set of tools and APIs (Application Programming Interfaces) that enable developers to securely access and use financial data from different banks and credit cards.</p>';
        $data['product_main_demo_link'] = '#';
        $data['product_main_demo_button_text'] = 'View Live Demo';
        $data['dedicated_theme_heading'] = 'The safer wayfor your users to link financial accounts.';
        $data['dedicated_theme_description'] = '<p>Help people fund their accounts and manage their savings.</p>';
        $data['dedicated_theme_sections'] = '[{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"Personal finances","dedicated_theme_section_description":"<p>Help people manage, budget, and make sense of their money.<\/p>","dedicated_theme_section_cards":{"1":{"title":"Account Aggregation","description":"Plaid allows users to link their bank accounts, credit cards, and other financial accounts from different institutions in one place. This simplifies the process of tracking and managing finances across multiple accounts."},"2":{"title":"Payment Initiation","description":"Developers can leverage Plaid is APIs to initiate payments from bank accounts, enabling users to make transactions directly from their accounts within an application."},"3":{"title":"Financial Applications","description":"Plaid enables developers to build applications that provide features such as personal finance management, budgeting, expense tracking, and financial planning. By utilizing Plaids APIs, these applications can securely access users financial data and provide insights and analysis."}}},{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"Lending and Underwriting & Identity Verification","dedicated_theme_section_description":" <p>Financial institutions and lending platforms can integrate with Plaid to streamline the loan application and underwriting process. By accessing an applicants financial data through Plaid, lenders can verify income, analyze spending patterns, and assess creditworthiness more efficiently. Plaids services can be used to verify the identity of individuals during user onboarding or authentication processes. By connecting to users bank accounts, Plaid can validate their ownership and identity information.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null},"2":{"title":null,"description":null},"3":{"title":null,"description":null}}}]';
        $data['dedicated_theme_sections_heading'] = '';
        $data['screenshots'] = '[{"screenshots":"","screenshots_heading":"Plaid"},{"screenshots":"","screenshots_heading":"Plaid"},{"screenshots":"","screenshots_heading":"Plaid"},{"screenshots":"","screenshots_heading":"Plaid"},{"screenshots":"","screenshots_heading":"Plaid"}]';
        $data['addon_heading'] = 'Why choose dedicated modulesfor Your Business?';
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
            if(!MarketplacePageSetting::where('name', '=', $key)->where('module', '=', 'Plaid')->exists()){
                MarketplacePageSetting::updateOrCreate(
                [
                    'name' => $key,
                    'module' => 'Plaid'

                ],
                [
                    'value' => $value
                ]);
            }
        }
    }
}
