<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandAudienceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update existing brands with audience data
        $brands = Brand::all();
        
        foreach ($brands as $brand) {
            // Generate audience data based on brand type
            $audienceData = $this->generateAudienceData($brand->name);
            
            $brand->update([
                'audiences' => json_encode($audienceData)
            ]);
        }
    }
    
    /**
     * Generate audience data based on brand name
     */
    private function generateAudienceData(string $brandName): array
    {
        // Default audience data structure
        $defaultAudience = [
            'demographics' => [
                'age_range' => ['25-54'],
                'gender' => ['All'],
                'income_level' => ['$50k+'],
                'education' => ["Bachelor's degree or higher"],
                'location' => ['Urban and suburban areas'],
                'occupation' => ['Marketing professionals', 'Business owners', 'Content creators']
            ],
            'psychographics' => [
                'interests' => ['Technology', 'AI', 'Content creation', 'Digital marketing'],
                'values' => ['Innovation', 'Efficiency', 'Quality'],
                'lifestyle' => ['Tech-savvy', 'Busy professionals', 'Early adopters'],
                'personas' => ['Marketing Manager Mary', 'Startup Founder Sam', 'Content Creator Chris']
            ],
            'behavioral_patterns' => [
                'online_behavior' => ['Active on professional networks', 'Researches AI tools', 'Values time-saving solutions'],
                'purchasing_behavior' => ['Willing to invest in quality tools', 'Seeks ROI justification', 'Prefers subscription models'],
                'brand_interactions' => ['Engages with educational content', 'Values customer support', 'Looks for case studies'],
                'pain_points' => ['Lack of time for content creation', 'Difficulty maintaining content quality', 'Need for consistent brand voice']
            ],
            'market_segments' => [
                'primary' => ['Small to medium businesses', 'Marketing agencies', 'E-commerce companies'],
                'secondary' => ['Large enterprises', 'Freelancers', 'Educational institutions'],
                'emerging' => ['Non-profit organizations', 'Healthcare providers', 'Financial services']
            ]
        ];
        
        // Customize based on brand name
        if (stripos($brandName, 'enterprise') !== false || stripos($brandName, 'business') !== false) {
            $defaultAudience['demographics']['age_range'] = ['30-60'];
            $defaultAudience['demographics']['income_level'] = ['$75k+'];
            $defaultAudience['demographics']['occupation'] = ['IT managers', 'Business executives', 'Technology decision-makers'];
            $defaultAudience['psychographics']['interests'] = ['Business technology', 'Digital transformation', 'Cybersecurity', 'Cloud computing'];
            $defaultAudience['psychographics']['values'] = ['Reliability', 'Security', 'Innovation'];
            $defaultAudience['psychographics']['lifestyle'] = ['Professional', 'Results-oriented', 'Strategic thinkers'];
            $defaultAudience['market_segments']['primary'] = ['Enterprise businesses', 'Technology companies', 'Financial institutions'];
        } elseif (stripos($brandName, 'creative') !== false || stripos($brandName, 'design') !== false) {
            $defaultAudience['demographics']['age_range'] = ['22-45'];
            $defaultAudience['demographics']['income_level'] = ['$35k+'];
            $defaultAudience['demographics']['education'] = ['Creative degrees or self-taught'];
            $defaultAudience['demographics']['location'] = ['Creative hubs and urban areas'];
            $defaultAudience['demographics']['occupation'] = ['Designers', 'Artists', 'Brand managers', 'Small business owners'];
            $defaultAudience['psychographics']['interests'] = ['Art and design', 'Brand storytelling', 'Creative expression', 'Trend awareness'];
            $defaultAudience['psychographics']['values'] = ['Creativity', 'Authenticity', 'Quality'];
            $defaultAudience['psychographics']['lifestyle'] = ['Artistic', 'Passionate', 'Detail-oriented'];
            $defaultAudience['market_segments']['primary'] = ['Creative agencies', 'Design-focused businesses', 'Artists and freelancers'];
        }
        
        return $defaultAudience;
    }
}
