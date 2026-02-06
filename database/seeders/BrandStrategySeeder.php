<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BrandStrategy;

class BrandStrategySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brandStrategies = array(
            array('id' => '1','brand_id' => '1','mission' => 'To empower businesses with AI-driven content creation tools','vision' => 'A world where every business can create compelling content effortlessly','values' => '["Innovation","Quality","User-Centric","Transparency"]','goals' => '["Become market leader in AI content generation","Achieve 1M+ users by 2025","Expand to 50+ countries","Maintain 95%+ customer satisfaction"]','target_audience' => '["Small to medium businesses","Content marketers","Social media managers","E-commerce businesses"]','unique_selling_proposition' => 'Advanced AI technology combined with user-friendly interface for professional-grade content creation','competitive_analysis' => '{"competitors":["Jasper","Copy.ai","Writesonic"],"strengths":["Advanced AI algorithms","Intuitive interface","Comprehensive content types"],"weaknesses":["Newer brand","Limited integrations"]}','created_at' => '2024-08-12 04:59:00','updated_at' => '2024-08-12 04:59:00'),
            array('id' => '2','brand_id' => '2','mission' => 'To deliver cutting-edge technology solutions that drive business transformation','vision' => 'A future where technology seamlessly integrates with business processes','values' => '["Excellence","Innovation","Integrity","Collaboration"]','goals' => '["Launch 3 new products annually","Achieve $10M revenue by 2025","Expand to enterprise clients","Maintain industry certifications"]','target_audience' => '["Enterprise businesses","Startups","Technology companies","Healthcare providers"]','unique_selling_proposition' => 'Customized technology solutions with proven track record of successful implementations','competitive_analysis' => '{"competitors":["IBM","Microsoft","Accenture"],"strengths":["Agile development","Industry expertise","Cost-effective solutions"],"weaknesses":["Limited global presence","Smaller team size"]}','created_at' => '2024-08-12 04:59:00','updated_at' => '2024-08-12 04:59:00'),
            array('id' => '3','brand_id' => '3','mission' => 'To create stunning visual experiences that captivate and inspire','vision' => 'A world where every brand has a compelling visual identity','values' => '["Creativity","Quality","Collaboration","Authenticity"]','goals' => '["Win 10 design awards annually","Expand portfolio to 500+ clients","Launch design academy","Achieve international recognition"]','target_audience' => '["Startups","Established brands","Creative agencies","E-commerce businesses"]','unique_selling_proposition' => 'Award-winning design team with strategic brand development approach','competitive_analysis' => '{"competitors":["Pentagram","Landor","Interbrand"],"strengths":["Personalized service","Strategic approach","Creative excellence"],"weaknesses":["Smaller scale","Limited budget options"]}','created_at' => '2024-08-12 04:59:00','updated_at' => '2024-08-12 04:59:00')
        );

        // BrandStrategy::insert($brandStrategies);
    }
}