<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(Tests\TestCase::class, RefreshDatabase::class);

it('renders the student and course index pages', function () {
    $this->get(route('students.index'))->assertOk();
    $this->get(route('courses.index'))->assertOk();
});

it('can create a student and course record', function () {
    $this->post(route('students.store'), [
        'name' => 'Alice Example',
        'email' => 'alice@example.com',
        'phone' => '123456789',
        'address' => '12 Example Road',
        'date_of_birth' => '2000-01-15',
    ])->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', [
        'email' => 'alice@example.com',
        'name' => 'Alice Example',
    ]);

    $this->post(route('courses.store'), [
        'name' => 'Laravel Basics',
        'description' => 'Learn the framewok basics.',
        'duration' => 8,
        'fee' => 299.99,
        'difficulty' => 'Easy',
        'is_active' => true,
    ])->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Basics',
        'difficulty' => 'Easy',
    ]);
});
