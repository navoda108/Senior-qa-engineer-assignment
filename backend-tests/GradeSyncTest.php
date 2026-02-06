<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\User;
use App\Models\Assignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('returns 200 for authenticated request', function () {
    Http::fake(); // Mock Turnitin

    $user = User::factory()->create();
    $assignment = Assignment::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/grade-sync', [
            'submission_id' => $assignment->id,
            'score' => 90
        ])
        ->assertStatus(200)
        ->assertJson(['message' => 'Grade synced']);

    $this->assertDatabaseHas('gradebooks', [
        'assignment_id' => $assignment->id,
        'score' => 90
    ]);
});

it('returns 401 if unauthenticated', function () {
    $this->postJson('/api/grade-sync', [])
        ->assertStatus(401);
});

it('returns 422 for invalid data', function () {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/grade-sync', [
            'submission_id' => 1,
            'score' => 200
        ])
        ->assertStatus(422);
});
