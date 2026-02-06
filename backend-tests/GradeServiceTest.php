<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

use App\Models\Assignment;
use App\Services\GradeService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('updates grade successfully', function () {
    $assignment = Assignment::factory()->create();
    $service = new GradeService();

    $grade = $service->updateGrade($assignment->id, 80);

    expect($grade->score)->toBe(80);
    $this->assertDatabaseHas('gradebooks', [
        'assignment_id' => $assignment->id,
        'score' => 80
    ]);
});

it('throws error for invalid score', function () {
    $assignment = Assignment::factory()->create();
    $service = new GradeService();

    $service->updateGrade($assignment->id, 150);
})->throws(InvalidArgumentException::class);
