<?php

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\User;

test('guests can view active campaigns', function () {
    $category = CampaignCategory::factory()->create();
    $campaigns = Campaign::factory()->count(3)->create([
        'status' => 'active',
        'category_id' => $category->id,
    ]);

    $response = $this->getJson('/api/campaigns');

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'campaigns' => [
                     '*' => [
                         'id',
                         'title',
                         'slug',
                         'description',
                         'goal_amount',
                         'current_amount',
                         'status',
                         'category',
                         'creator',
                     ],
                 ],
                 'pagination',
             ]);

    expect(count($response->json('campaigns')))->toBe(3);
});

test('guests can view campaign details', function () {
    $category = CampaignCategory::factory()->create();
    $user = User::factory()->create();
    $campaign = Campaign::factory()->create([
        'status' => 'active',
        'category_id' => $category->id,
        'created_by' => $user->id,
    ]);

    $response = $this->getJson("/api/campaigns/{$campaign->slug}");

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'campaign' => [
                     'id',
                     'title',
                     'slug',
                     'description',
                     'goal_amount',
                     'current_amount',
                     'status',
                     'category',
                     'creator',
                 ],
             ]);

    expect($response->json('campaign.id'))->toBe($campaign->id);
});

test('authenticated user can create campaign', function () {
    $user = User::factory()->create();
    $category = CampaignCategory::factory()->create();
    
    actingAsUser($user);

    $campaignData = [
        'title' => 'Test Campaign',
        'description' => 'This is a test campaign description.',
        'goal_amount' => 1000.00,
        'category_id' => $category->id,
        'end_date' => now()->addDays(30)->toDateString(),
    ];

    $response = $this->postJson('/api/campaigns', $campaignData);

    $response->assertStatus(201)
             ->assertJsonStructure([
                 'message',
                 'campaign' => [
                     'id',
                     'title',
                     'slug',
                     'description',
                     'goal_amount',
                     'status',
                     'created_by',
                 ],
             ]);

    expect($response->json('campaign.title'))->toBe('Test Campaign');
    expect($response->json('campaign.status'))->toBe('pending');
    expect($response->json('campaign.created_by'))->toBe($user->id);

    $this->assertDatabaseHas('campaigns', [
        'title' => 'Test Campaign',
        'created_by' => $user->id,
        'status' => 'pending',
    ]);
});

test('campaign requires valid data', function () {
    $user = User::factory()->create();
    
    actingAsUser($user);

    $response = $this->postJson('/api/campaigns', []);

    $response->assertStatus(422)
             ->assertJsonValidationErrors([
                 'title',
                 'description',
                 'goal_amount',
                 'category_id',
             ]);
});

test('authenticated user can update their own campaign', function () {
    $user = User::factory()->create();
    $category = CampaignCategory::factory()->create();
    $campaign = Campaign::factory()->create([
        'created_by' => $user->id,
        'category_id' => $category->id,
        'status' => 'draft',
    ]);
    
    actingAsUser($user);

    $updateData = [
        'title' => 'Updated Campaign Title',
        'description' => 'Updated description',
    ];

    $response = $this->putJson("/api/campaigns/{$campaign->id}", $updateData);

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'message',
                 'campaign',
             ]);

    expect($response->json('campaign.title'))->toBe('Updated Campaign Title');

    $campaign->refresh();
    expect($campaign->title)->toBe('Updated Campaign Title');
});

test('user cannot update another users campaign', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $category = CampaignCategory::factory()->create();
    $campaign = Campaign::factory()->create([
        'created_by' => $user1->id,
        'category_id' => $category->id,
    ]);
    
    actingAsUser($user2);

    $response = $this->putJson("/api/campaigns/{$campaign->id}", [
        'title' => 'Hacked Title',
    ]);

    $response->assertStatus(403);
});

test('authenticated user can view their campaigns', function () {
    $user = User::factory()->create();
    $category = CampaignCategory::factory()->create();
    $campaigns = Campaign::factory()->count(2)->create([
        'created_by' => $user->id,
        'category_id' => $category->id,
    ]);
    
    // Create campaign by another user
    Campaign::factory()->create([
        'created_by' => User::factory()->create()->id,
        'category_id' => $category->id,
    ]);
    
    actingAsUser($user);

    $response = $this->getJson('/api/user/campaigns');

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'campaigns',
                 'pagination',
             ]);

    expect(count($response->json('campaigns')))->toBe(2);
    
    foreach ($response->json('campaigns') as $campaign) {
        expect($campaign['created_by'])->toBe($user->id);
    }
});

test('guests can view campaign categories', function () {
    $categories = CampaignCategory::factory()->count(3)->create([
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/campaigns/categories');

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'categories' => [
                     '*' => [
                         'id',
                         'name',
                         'slug',
                         'description',
                         'color',
                         'is_active',
                     ],
                 ],
             ]);

    expect(count($response->json('categories')))->toBe(3);
});
