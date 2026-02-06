<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BrandVoice;

class BrandVoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brandVoices = array(
            array('id' => '1','brand_id' => '1','tone' => 'Professional','style' => 'Clear and concise','language' => 'Technical yet accessible','personality' => 'Innovative and forward-thinking','messaging_framework' => '{"value_proposition":"Empowering businesses with cutting-edge AI technology","key_messages":["AI-powered content creation made simple","Professional-grade results every time","Scale your content production effortlessly"],"tagline":"Intelligence. Creativity. Results."}','content_guidelines' => '{"do":["Use clear, benefit-focused language","Highlight AI capabilities and ease of use","Focus on business outcomes and ROI"],"dont":["Use overly technical jargon","Make unrealistic AI promises","Focus solely on features without benefits"]}','created_at' => '2024-08-12 05:01:00','updated_at' => '2024-08-12 05:01:00'),
            array('id' => '2','brand_id' => '2','tone' => 'Professional','style' => 'Authoritative and trustworthy','language' => 'Business-focused','personality' => 'Reliable and innovative','messaging_framework' => '{"value_proposition":"Transforming businesses through technology","key_messages":["Proven technology solutions","Expert implementation and support","Future-ready business transformation"],"tagline":"Innovation. Implementation. Impact."}','content_guidelines' => '{"do":["Use industry-specific terminology appropriately","Highlight case studies and success stories","Emphasize security and reliability"],"dont":["Use vague technology buzzwords","Make promises you cannot keep","Focus on technology over business value"]}','created_at' => '2024-08-12 05:01:00','updated_at' => '2024-08-12 05:01:00'),
            array('id' => '3','brand_id' => '3','tone' => 'Creative','style' => 'Inspiring and artistic','language' => 'Vibrant and expressive','personality' => 'Bold and imaginative','messaging_framework' => '{"value_proposition":"Bringing creative visions to life","key_messages":["Unique creative solutions","Award-winning design expertise","Brand transformation through creativity"],"tagline":"Create. Inspire. Transform."}','content_guidelines' => '{"do":["Use vivid and descriptive language","Showcase creative process and inspiration","Highlight artistic expertise and innovation"],"dont":["Use generic creative clichés","Focus only on aesthetics without strategy","Use overly complex artistic terminology"]}','created_at' => '2024-08-12 05:01:00','updated_at' => '2024-08-12 05:01:00')
        );

        // BrandVoice::insert($brandVoices);
    }
}