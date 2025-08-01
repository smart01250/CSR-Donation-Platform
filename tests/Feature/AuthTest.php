<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('user can login with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'test@acme.corp',
        'password' => Hash::make('password'),
        'is_active' => true,
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'test@acme.corp',
        'password' => 'password',
    ]);

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'user' => [
                     'id',
                     'employee_id',
                     'first_name',
                     'last_name',
                     'email',
                     'role',
                     'is_admin',
                 ],
                 'token',
             ]);

    expect($response->json('user.email'))->toBe('test@acme.corp');
});

test('user cannot login with invalid credentials', function () {
    $user = User::factory()->create([
        'email' => 'test@acme.corp',
        'password' => Hash::make('password'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'test@acme.corp',
        'password' => 'wrong-password',
    ]);

    $response->assertStatus(422)
             ->assertJsonValidationErrors(['email']);
});

test('inactive user cannot login', function () {
    $user = User::factory()->create([
        'email' => 'test@acme.corp',
        'password' => Hash::make('password'),
        'is_active' => false,
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'test@acme.corp',
        'password' => 'password',
    ]);

    $response->assertStatus(422)
             ->assertJsonValidationErrors(['email']);
});

test('authenticated user can logout', function () {
    $user = User::factory()->create();
    
    actingAsUser($user);

    $response = $this->postJson('/api/logout');

    $response->assertStatus(200)
             ->assertJson(['message' => 'Logged out successfully']);
});

test('authenticated user can get their profile', function () {
    $user = User::factory()->create();
    
    actingAsUser($user);

    $response = $this->getJson('/api/user');

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'user' => [
                     'id',
                     'employee_id',
                     'first_name',
                     'last_name',
                     'email',
                     'role',
                     'is_admin',
                 ],
             ]);

    expect($response->json('user.id'))->toBe($user->id);
});

test('authenticated user can update their profile', function () {
    $user = User::factory()->create();
    
    actingAsUser($user);

    $response = $this->putJson('/api/user/profile', [
        'first_name' => 'Updated',
        'last_name' => 'Name',
        'phone' => '123-456-7890',
    ]);

    $response->assertStatus(200)
             ->assertJson([
                 'message' => 'Profile updated successfully',
                 'user' => [
                     'first_name' => 'Updated',
                     'last_name' => 'Name',
                     'phone' => '123-456-7890',
                 ],
             ]);

    $user->refresh();
    expect($user->first_name)->toBe('Updated');
    expect($user->last_name)->toBe('Name');
    expect($user->phone)->toBe('123-456-7890');
});

test('authenticated user can change their password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('old-password'),
    ]);
    
    actingAsUser($user);

    $response = $this->putJson('/api/user/password', [
        'current_password' => 'old-password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertStatus(200)
             ->assertJson(['message' => 'Password changed successfully']);

    $user->refresh();
    expect(Hash::check('new-password', $user->password))->toBeTrue();
});

test('user cannot change password with wrong current password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('old-password'),
    ]);
    
    actingAsUser($user);

    $response = $this->putJson('/api/user/password', [
        'current_password' => 'wrong-password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertStatus(422)
             ->assertJsonValidationErrors(['current_password']);
});
