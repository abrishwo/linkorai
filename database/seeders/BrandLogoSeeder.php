<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BrandLogo;

class BrandLogoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $brandLogos = array(
        //     array('id' => '1','brand_id' => '1','logo_type' => 'primary','logo_url' => '/branding-assets/linkorai-logo.png','logo_variations' => '{"color":"#2563EB","monochrome_dark":"/branding-assets/linkorai-logo-white.png","monochrome_light":"/branding-assets/linkorai-logo.png","icon":"/branding-assets/linkorai-favicon.png"}','usage_guidelines' => '{"clear_space":"Minimum clear space equal to logo height","minimum_size":"50px width for digital, 25mm for print","background_usage":["Light backgrounds preferred","Dark backgrounds with white version"],"prohibited_usage":["Do not alter colors","Do not add effects","Do not stretch or distort"]}','created_at' => '2024-08-12 05:02:00','updated_at' => '2024-08-12 05:02:00'),
        //     array('id' => '2','brand_id' => '2','logo_type' => 'primary','logo_url' => '/branding-assets/linkorai-logo.png','logo_variations' => '{"color":"#10B981","monochrome_dark":"/branding-assets/linkorai-logo-white.png","monochrome_light":"/branding-assets/linkorai-logo.png","icon":"/branding-assets/linkorai-favicon.png"}','usage_guidelines' => '{"clear_space":"Minimum clear space equal to logo height","minimum_size":"50px width for digital, 25mm for print","background_usage":["White backgrounds preferred","Colored backgrounds with appropriate contrast"],"prohibited_usage":["Do not rotate logo","Do not add drop shadows","Do not change proportions"]}','created_at' => '2024-08-12 05:02:00','updated_at' => '2024-08-12 05:02:00'),
        //     array('id' => '3','brand_id' => '3','logo_type' => 'primary','logo_url' => '/branding-assets/linkorai-logo.png','logo_variations' => '{"color":"#7C3AED","monochrome_dark":"/branding-assets/linkorai-logo-white.png","monochrome_light":"/branding-assets/linkorai-logo.png","icon":"/branding-assets/linkorai-favicon.png"}','usage_guidelines' => '{"clear_space":"Minimum clear space equal to 1.5x logo height","minimum_size":"60px width for digital, 30mm for print","background_usage":["Light backgrounds preferred","Dark backgrounds with white version"],"prohibited_usage":["Do not add gradients","Do not outline logo","Do not use in inappropriate contexts"]}','created_at' => '2024-08-12 05:02:00','updated_at' => '2024-08-12 05:02:00')
        // );

        // BrandLogo::insert($brandLogos);
    }
}