<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(Tests\TestCase::class, RefreshDatabase::class)->in('Feature');

it('allows an admin to create a store without a profile image', function () {
    Role::firstOrCreate(['name' => 'admin']);

    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin, 'sanctum')
        ->postJson('/api/stores', [
            'name' => 'Test Store',
        ]);

    $response->assertStatus(201);
    $response->assertJsonPath('data.name', 'Test Store');
    $this->assertDatabaseHas('stores', [
        'name' => 'Test Store',
    ]);
});
