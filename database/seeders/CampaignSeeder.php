<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\User;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories and users
        $categories = CampaignCategory::all();
        $users = User::where('role', 'employee')->get();
        $admin = User::where('role', 'admin')->first();

        if ($categories->isEmpty() || $users->isEmpty()) {
            $this->command->warn('No categories or users found. Skipping campaign seeding.');
            return;
        }

        $campaigns = [
            [
                'title' => 'Help Local Food Bank',
                'description' => 'Supporting families in need during difficult times by providing essential food supplies to our local community food bank.',
                'full_description' => 'Our local food bank has seen a significant increase in demand over the past year. Many families in our community are struggling to put food on the table. This campaign aims to raise funds to purchase essential food items including canned goods, fresh produce, dairy products, and other necessities. Every dollar donated will go directly toward purchasing food that will be distributed to families in need. The food bank serves over 500 families monthly and with your help, we can ensure no one in our community goes hungry.',
                'goal_amount' => 5000.00,
                'current_amount' => 2750.00,
                'donors_count' => 28,
                'category_id' => $categories->where('name', 'Food Security')->first()?->id ?? $categories->first()->id,
                'created_by' => $users->random()->id,
                'status' => 'active',
                'is_featured' => true,
                'start_date' => now()->subDays(15),
                'end_date' => now()->addDays(45),
                'tags' => ['food', 'community', 'families'],
                'approved_at' => now()->subDays(10),
                'approved_by' => $admin?->id,
            ],
            [
                'title' => 'School Technology Fund',
                'description' => 'Providing laptops and tablets to underprivileged students to ensure equal access to digital learning opportunities.',
                'full_description' => 'The digital divide has become more apparent than ever, especially in education. Many students lack access to basic technology needed for online learning and homework completion. This campaign seeks to bridge that gap by providing laptops and tablets to students who need them most. We partner with local schools to identify students who would benefit from this technology. Each device comes with educational software and internet connectivity support. Our goal is to ensure every student has the tools they need to succeed in their education.',
                'goal_amount' => 8000.00,
                'current_amount' => 3200.00,
                'donors_count' => 16,
                'category_id' => $categories->where('name', 'Education')->first()?->id ?? $categories->first()->id,
                'created_by' => $users->random()->id,
                'status' => 'active',
                'is_featured' => true,
                'start_date' => now()->subDays(20),
                'end_date' => now()->addDays(40),
                'tags' => ['education', 'technology', 'students'],
                'approved_at' => now()->subDays(15),
                'approved_by' => $admin?->id,
            ],
            [
                'title' => 'Community Garden Project',
                'description' => 'Creating a sustainable community garden to promote healthy eating and environmental awareness in our neighborhood.',
                'full_description' => 'Our community garden project aims to transform an unused lot into a thriving green space where residents can grow their own fresh produce. This initiative promotes sustainable living, provides access to healthy food options, and creates a gathering place for community members. The garden will feature raised beds, composting systems, rainwater collection, and educational signage about sustainable gardening practices. We also plan to host workshops on organic gardening, nutrition, and environmental conservation.',
                'goal_amount' => 3500.00,
                'current_amount' => 1800.00,
                'donors_count' => 22,
                'category_id' => $categories->where('name', 'Environment')->first()?->id ?? $categories->first()->id,
                'created_by' => $users->random()->id,
                'status' => 'active',
                'is_featured' => false,
                'start_date' => now()->subDays(10),
                'end_date' => now()->addDays(50),
                'tags' => ['environment', 'community', 'sustainability'],
                'approved_at' => now()->subDays(5),
                'approved_by' => $admin?->id,
            ],
            [
                'title' => 'Emergency Medical Fund',
                'description' => 'Supporting families facing unexpected medical expenses and helping them access necessary healthcare services.',
                'full_description' => 'Medical emergencies can happen to anyone and often come with overwhelming financial burdens. This fund provides immediate financial assistance to families facing unexpected medical expenses, including hospital bills, prescription medications, medical equipment, and transportation to medical appointments. We work directly with healthcare providers and social workers to identify families in need and ensure funds are used appropriately. No one should have to choose between their health and financial stability.',
                'goal_amount' => 10000.00,
                'current_amount' => 6500.00,
                'donors_count' => 45,
                'category_id' => $categories->where('name', 'Healthcare')->first()?->id ?? $categories->first()->id,
                'created_by' => $users->random()->id,
                'status' => 'active',
                'is_featured' => true,
                'start_date' => now()->subDays(25),
                'end_date' => now()->addDays(35),
                'tags' => ['healthcare', 'emergency', 'families'],
                'approved_at' => now()->subDays(20),
                'approved_by' => $admin?->id,
            ],
            [
                'title' => 'Youth Arts Program',
                'description' => 'Funding art supplies and classes for underprivileged youth to explore their creativity and develop artistic skills.',
                'full_description' => 'Art education plays a crucial role in child development, fostering creativity, self-expression, and critical thinking skills. Unfortunately, many schools have reduced or eliminated arts programs due to budget constraints. Our Youth Arts Program provides free art classes, supplies, and mentorship to children who might not otherwise have access to artistic education. We offer classes in painting, drawing, sculpture, digital art, and music. The program also includes field trips to museums and art galleries.',
                'goal_amount' => 4500.00,
                'current_amount' => 1200.00,
                'donors_count' => 18,
                'category_id' => $categories->where('name', 'Arts & Culture')->first()?->id ?? $categories->first()->id,
                'created_by' => $users->random()->id,
                'status' => 'active',
                'is_featured' => false,
                'start_date' => now()->subDays(8),
                'end_date' => now()->addDays(52),
                'tags' => ['arts', 'youth', 'education'],
                'approved_at' => now()->subDays(3),
                'approved_by' => $admin?->id,
            ],
            [
                'title' => 'Senior Technology Training',
                'description' => 'Teaching seniors how to use smartphones, tablets, and computers to stay connected with family and access online services.',
                'full_description' => 'The digital age has left many seniors feeling isolated and unable to access important online services. Our Senior Technology Training program provides one-on-one and group instruction to help older adults become comfortable with modern technology. We cover basics like email, video calling, online banking, telehealth appointments, and social media. Classes are held in a patient, supportive environment with volunteer instructors who understand the unique challenges seniors face when learning new technology.',
                'goal_amount' => 2500.00,
                'current_amount' => 800.00,
                'donors_count' => 12,
                'category_id' => $categories->where('name', 'Technology for Good')->first()?->id ?? $categories->first()->id,
                'created_by' => $users->random()->id,
                'status' => 'pending',
                'is_featured' => false,
                'start_date' => now()->addDays(5),
                'end_date' => now()->addDays(65),
                'tags' => ['seniors', 'technology', 'training'],
            ],
        ];

        foreach ($campaigns as $campaignData) {
            Campaign::create($campaignData);
        }

        $this->command->info('Created ' . count($campaigns) . ' sample campaigns.');
    }
}
