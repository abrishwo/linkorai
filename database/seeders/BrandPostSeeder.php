<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BrandPost;

class BrandPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brandPosts = array(
            array('id' => '1','brand_id' => '1','title' => 'The Future of Content Creation: How AI is Revolutionizing Marketing','slug' => 'future-of-content-creation-ai-marketing','content' => '<h2>The AI Content Revolution</h2><p>Artificial intelligence is transforming the way businesses create and distribute content. From blog posts to social media updates, AI-powered tools are enabling marketers to produce high-quality content at unprecedented speed and scale.</p><h3>Benefits of AI Content Creation</h3><ul><li>Increased content production efficiency</li><li>Consistent brand voice and messaging</li><li>Personalized content for different audience segments</li><li>Real-time content optimization</li></ul><h3>What This Means for Marketers</h3><p>Marketers can now focus on strategy and creativity while AI handles the heavy lifting of content generation. This shift allows for more experimentation, faster iteration, and better ROI on content marketing efforts.</p>','status' => 'published','featured_image' => '/branding-assets/linkorai-logo.png','meta_description' => 'Discover how AI is revolutionizing content creation and what it means for the future of marketing.','tags' => '["AI","Content Creation","Marketing","Technology"]','created_at' => '2024-08-12 05:05:00','updated_at' => '2024-08-12 05:05:00'),
            array('id' => '2','brand_id' => '2','title' => 'Digital Transformation: Key Strategies for Business Success','slug' => 'digital-transformation-strategies-business','content' => '<h2>Navigating Digital Transformation</h2><p>In today\'s rapidly evolving business landscape, digital transformation is no longer optional—it\'s essential for survival and growth. Companies across all industries are embracing digital technologies to enhance customer experiences, streamline operations, and drive innovation.</p><h3>Essential Components</h3><ul><li>Cloud computing and infrastructure modernization</li><li>Advanced analytics and data-driven decision making</li><li>Customer experience optimization</li><li>Operational efficiency through automation</li></ul><h3>Implementation Strategies</h3><p>Successful digital transformation requires a comprehensive approach that aligns technology initiatives with business objectives. This includes investing in the right talent, fostering a culture of innovation, and maintaining flexibility to adapt to changing market conditions.</p>','status' => 'published','featured_image' => '/branding-assets/linkorai-logo.png','meta_description' => 'Learn key strategies for successful digital transformation in your business.','tags' => '["Digital Transformation","Business Strategy","Technology","Innovation"]','created_at' => '2024-08-12 05:05:00','updated_at' => '2024-08-12 05:05:00'),
            array('id' => '3','brand_id' => '3','title' => 'The Power of Visual Branding: Creating Memorable Experiences','slug' => 'visual-branding-memorable-experiences','content' => '<h2>Visual Branding Essentials</h2><p>Visual branding goes beyond just having a logo—it encompasses every visual element that represents your brand. From color schemes to typography, imagery to layout, each component works together to create a cohesive and memorable brand experience.</p><h3>Key Elements of Effective Visual Branding</h3><ul><li>Consistent color palette that evokes the right emotions</li><li>Typography that reflects your brand personality</li><li>Imagery that tells your brand story</li><li>Layout and spacing that enhances readability</li></ul><h3>Impact on Brand Recognition</h3><p>Strong visual branding increases brand recognition by up to 80%. When customers can easily identify your brand through visual elements alone, you build trust, loyalty, and long-term relationships that drive business success.</p>','status' => 'published','featured_image' => '/branding-assets/linkorai-logo.png','meta_description' => 'Discover the power of visual branding and how to create memorable brand experiences.','tags' => '["Branding","Visual Design","Marketing","Creativity"]','created_at' => '2024-08-12 05:05:00','updated_at' => '2024-08-12 05:05:00')
        );

        // BrandPost::insert($brandPosts);
    }
}