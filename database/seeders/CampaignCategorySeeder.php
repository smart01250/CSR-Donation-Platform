<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CampaignCategory;

class CampaignCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Education',
                'description' => 'Supporting educational initiatives and scholarships',
                'icon' => 'academic-cap',
                'color' => '#3B82F6',
                'sort_order' => 1,
            ],
            [
                'name' => 'Healthcare',
                'description' => 'Medical assistance and healthcare support',
                'icon' => 'heart',
                'color' => '#EF4444',
                'sort_order' => 2,
            ],
            [
                'name' => 'Environment',
                'description' => 'Environmental conservation and sustainability',
                'icon' => 'globe-alt',
                'color' => '#10B981',
                'sort_order' => 3,
            ],
            [
                'name' => 'Community Development',
                'description' => 'Local community improvement projects',
                'icon' => 'home',
                'color' => '#F59E0B',
                'sort_order' => 4,
            ],
            [
                'name' => 'Disaster Relief',
                'description' => 'Emergency response and disaster recovery',
                'icon' => 'shield-exclamation',
                'color' => '#DC2626',
                'sort_order' => 5,
            ],
            [
                'name' => 'Arts & Culture',
                'description' => 'Supporting arts, culture, and creative initiatives',
                'icon' => 'color-swatch',
                'color' => '#8B5CF6',
                'sort_order' => 6,
            ],
            [
                'name' => 'Technology for Good',
                'description' => 'Technology solutions for social impact',
                'icon' => 'computer-desktop',
                'color' => '#06B6D4',
                'sort_order' => 7,
            ],
            [
                'name' => 'Food Security',
                'description' => 'Fighting hunger and food insecurity',
                'icon' => 'cake',
                'color' => '#F97316',
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $category) {
            CampaignCategory::create($category);
        }
    }
}
