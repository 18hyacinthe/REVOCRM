<?php

namespace Workdo\AIImage\Database\Seeders;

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
        $module = 'AIImage';

        $data['product_main_banner'] = '';
        $data['product_main_status'] = 'on';
        $data['product_main_heading'] = 'AI Image';
        $data['product_main_description'] = '<p>The AI Image module a powerful tool designed to assist content creators and digital marketers in swiftly generating visually captivating images. Users can provide image descriptions and select the desired image type, be it “Realistic” or “Artistic”. When the artistic image type is selected, the users will have more options to choose the art styles, color styles, and image moods. The module offers customizable options for image resolution and the number of desired image results. The final results can be saved with a customized name, downloaded, or removed by the users. Utilizing advanced artificial intelligence algorithms, AI Image transforms images into AI-generated art, enabling users to effortlessly create stunning images. This tool is particularly advantageous for individuals seeking to produce high-quality images within tight timelines, as it streamlines the process with minimal effort required.</p>';
        $data['product_main_demo_link'] = '#';
        $data['product_main_demo_button_text'] = 'View Live Demo';
        $data['dedicated_theme_heading'] = 'AI Image Designer ASSISTANT AND Image GENERATOR TOOL';
        $data['dedicated_theme_description'] = '<p>AI Image can transform your ideas into visually stunning creations, leveraging the power of artificial intelligence.</p>';
        $data['dedicated_theme_sections'] = '[{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"Increased Productivity ","dedicated_theme_section_description":"","dedicated_theme_section_cards":{"1":{"title":"Time-Saving","description":"With AI Document ability to generate content at scale, businesses can produce a large volume of articles, blog posts, social media content, and more, increasing productivity and content output."},"2":{"title":"Cost-Effective","description":"AI Document eliminates the need to hire or outsource content writers, reducing costs associated with content creation."},"3":{"title":"Consistency","description":"AI Document ensures consistency in tone, style, and brand voice throughout the generated content, maintaining a cohesive brand image."}}},{"dedicated_theme_section_image":"","dedicated_theme_section_heading":"Unleash your visual imagination","dedicated_theme_section_description":" <p>Create stunning visuals, lifelike illustrations, and captivating graphics effortlessly. From generating realistic landscapes to designing imaginative characters, the Image Generator harnesses the power of artificial intelligence to bring your creative visions to life. With intuitive controls and a vast array of style options, it is a versatile tool that empowers you to craft visually stunning masterpieces in a matter of moments. Explore endless possibilities and let your creativity soar with the AI Image Generator.<\/p>","dedicated_theme_section_cards":{"1":{"title":null,"description":null},"2":{"title":null,"description":null},"3":{"title":null,"description":null}}}]';
        $data['dedicated_theme_sections_heading'] = '';
        $data['screenshots'] = '[{"screenshots":"","screenshots_heading":"AIImage"},{"screenshots":"","screenshots_heading":"AIImage"},{"screenshots":"","screenshots_heading":"AIImage"},{"screenshots":"","screenshots_heading":"AIImage"},{"screenshots":"","screenshots_heading":"AIImage"}]';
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

        foreach ($data as $key => $value) {
            if (!MarketplacePageSetting::where('name', '=', $key)->where('module', '=', $module)->exists()) {
                MarketplacePageSetting::updateOrCreate(
                    [
                        'name' => $key,
                        'module' => $module

                    ],
                    [
                        'value' => $value
                    ]
                );
            }
        }
    }
}
