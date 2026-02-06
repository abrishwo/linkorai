<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BrandSlogan;

class BrandSloganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brandSlogans = array(
            array('id' => '1','brand_id' => '1','slogan' => 'Intelligence. Creativity. Results.','tagline' => 'AI-Powered Content Creation','messaging_variations' => '{"primary":"Transform your content with AI","secondary":"Professional content, powered by intelligence","tertiary":"Create smarter, not harder"}','usage_contexts' => '{"website_headline":"Intelligence. Creativity. Results.","marketing_materials":"AI-Powered Content Creation","social_media":"Transform your content with AI","email_campaigns":"Professional content, powered by intelligence"}','created_at' => '2024-08-12 05:04:00','updated_at' => '2024-08-12 05:04:00'),
            array('id' => '2','brand_id' => '2','slogan' => 'Innovation. Implementation. Impact.','tagline' => 'Technology Solutions for Tomorrow','messaging_variations' => '{"primary":"Transforming businesses through technology","secondary":"Your technology partner for growth","tertiary":"Innovative solutions, proven results"}','usage_contexts' => '{"website_headline":"Innovation. Implementation. Impact.","marketing_materials":"Technology Solutions for Tomorrow","social_media":"Transforming businesses through technology","email_campaigns":"Your technology partner for growth"}','created_at' => '2024-08-12 05:04:00','updated_at' => '2024-08-12 05:04:00'),
            array('id' => '3','brand_id' => '3','slogan' => 'Create. Inspire. Transform.','tagline' => 'Where Creativity Meets Strategy','messaging_variations' => '{"primary":"Bringing creative visions to life","secondary":"Design that makes a difference","tertiary":"Creative solutions for brand success"}','usage_contexts' => '{"website_headline":"Create. Inspire. Transform.","marketing_materials":"Where Creativity Meets Strategy","social_media":"Bringing creative visions to life","email_campaigns":"Design that makes a difference"}','created_at' => '2024-08-12 05:04:00','updated_at' => '2024-08-12 05:04:00')
        );

        // BrandSlogan::insert($brandSlogans);
    }
}