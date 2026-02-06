<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BrandIdentity;

class BrandIdentitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brandIdentities = array(
            array('id' => '1','category_id' => '1','color_palette' => '{"primary":"#2563EB","secondary":"#7C3AED","accent":"#10B981","neutral":"#1F2937","text":"#111827","background":"#FFFFFF"}','typography' => '{"primary_font":"Inter","secondary_font":"Roboto","font_weights":["300","400","500","600","700"],"font_sizes":["12px","14px","16px","18px","20px","24px","32px","48px"]}','logo_variations' => '{"primary":"/branding-assets/linkorai-logo.png","secondary":"/branding-assets/linkorai-logo-white.png","icon":"/branding-assets/linkorai-favicon.png","favicon":"/branding-assets/linkorai-favicon.png"}','imagery_style' => '{"photography":"Clean, modern tech photography","illustrations":"Minimalist geometric patterns","icons":"Simple, line-based icons","graphics":"Abstract tech-inspired visuals"}','tone_of_voice' => '{"personality":"Innovative","attitude":"Professional","emotions":"Inspiring","values":"Trustworthy"}','brand_guidelines' => '{"logo_usage":"Use primary logo on light backgrounds, secondary on dark","color_usage":"Primary color for CTAs, secondary for accents","typography_usage":"Primary font for headings, secondary for body text","spacing":"Maintain consistent padding and margins","accessibility":"Ensure proper contrast ratios"}','created_at' => '2024-08-12 05:00:00','updated_at' => '2024-08-12 05:00:00'),
            array('id' => '2','category_id' => '2','color_palette' => '{"primary":"#10B981","secondary":"#3B82F6","accent":"#F59E0B","neutral":"#6B7280","text":"#111827","background":"#FFFFFF"}','typography' => '{"primary_font":"Open Sans","secondary_font":"Source Sans Pro","font_weights":["300","400","600","700"],"font_sizes":["12px","14px","16px","18px","20px","24px","30px","36px"]}','logo_variations' => '{"primary":"/branding-assets/linkorai-logo.png","secondary":"/branding-assets/linkorai-logo-white.png","icon":"/branding-assets/linkorai-favicon.png","favicon":"/branding-assets/linkorai-favicon.png"}','imagery_style' => '{"photography":"Professional business and technology imagery","illustrations":"Clean data visualization graphics","icons":"Modern flat design icons","graphics":"Tech-focused abstract patterns"}','tone_of_voice' => '{"personality":"Professional","attitude":"Innovative","emotions":"Confident","values":"Reliable"}','brand_guidelines' => '{"logo_usage":"Use full color logo on white backgrounds","color_usage":"Primary for main elements, accent for highlights","typography_usage":"Primary font for all communications","spacing":"Consistent 8px grid system","accessibility":"WCAG AA compliance required"}','created_at' => '2024-08-12 05:00:00','updated_at' => '2024-08-12 05:00:00'),
            array('id' => '3','category_id' => '3','color_palette' => '{"primary":"#7C3AED","secondary":"#EC4899","accent":"#F59E0B","neutral":"#64748B","text":"#0F172A","background":"#FFFFFF"}','typography' => '{"primary_font":"Playfair Display","secondary_font":"Lato","font_weights":["400","500","600","700","900"],"font_sizes":["12px","14px","16px","18px","22px","28px","36px","48px"]}','logo_variations' => '{"primary":"/branding-assets/linkorai-logo.png","secondary":"/branding-assets/linkorai-logo-white.png","icon":"/branding-assets/linkorai-favicon.png","favicon":"/branding-assets/linkorai-favicon.png"}','imagery_style' => '{"photography":"Artistic and creative lifestyle photography","illustrations":"Hand-drawn style illustrations","icons":"Custom designed creative icons","graphics":"Bold geometric and abstract designs"}','tone_of_voice' => '{"personality":"Creative","attitude":"Inspiring","emotions":"Passionate","values":"Authentic"}','brand_guidelines' => '{"logo_usage":"Use with adequate clear space around logo","color_usage":"Primary for brand elements, secondary for accents","typography_usage":"Playfair for headlines, Lato for body","spacing":"Generous whitespace for premium feel","accessibility":"High contrast for readability"}','created_at' => '2024-08-12 05:00:00','updated_at' => '2024-08-12 05:00:00')
        );

        BrandIdentity::insert($brandIdentities);
    }
}