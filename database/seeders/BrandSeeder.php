<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = array(
            array('id' => '1','uuid' => '33333333-3333-3333-3333-333333333333','name' => 'LinkorAI','description' => 'AI-powered content generation platform','industry' => 'Technology','website' => 'https://linkorai.com','email' => 'info@linkorai.com','phone' => '+1 (555) 123-4567','address' => '123 AI Street, Tech City, CA 94105','logo' => '/branding-assets/linkorai-logo.png','favicon' => '/branding-assets/linkorai-favicon.png','status' => 'active','created_at' => '2024-08-12 04:58:00','updated_at' => '2024-08-12 04:58:00'),
            array('id' => '2','uuid' => '44444444-4444-4444-4444-444444444444','name' => 'TechCorp','description' => 'Innovative technology solutions provider','industry' => 'Technology','website' => 'https://techcorp.com','email' => 'contact@techcorp.com','phone' => '+1 (555) 987-6543','address' => '456 Innovation Ave, Silicon Valley, CA 94025','logo' => '/branding-assets/linkorai-logo.png','favicon' => '/branding-assets/linkorai-favicon.png','status' => 'active','created_at' => '2024-08-12 04:58:00','updated_at' => '2024-08-12 04:58:00'),
            array('id' => '3','uuid' => '55555555-5555-5555-5555-555555555555','name' => 'CreativeStudio','description' => 'Creative design and branding agency','industry' => 'Creative','website' => 'https://creativestudio.com','email' => 'hello@creativestudio.com','phone' => '+1 (555) 555-0123','address' => '789 Art Lane, Design District, NY 10001','logo' => '/branding-assets/linkorai-logo.png','favicon' => '/branding-assets/linkorai-favicon.png','status' => 'active','created_at' => '2024-08-12 04:58:00','updated_at' => '2024-08-12 04:58:00')
        );

        // Brand::insert($brands);
    }
}
