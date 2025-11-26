<?php

use App\Models\Course;
use Carbon\Carbon;

use function Pest\Laravel\get;

it('shows courses overview', function () {
    // Arrange
    $firstCourse = Course::factory()->released()->create();
    $secondCourse = Course::factory()->released()->create();
    $thirdCourse = Course::factory()->released()->create();

    // Act & Assert
    get(route('pages.home'))
        ->assertSeeText([
            $firstCourse->title,
            $firstCourse->description,
            $secondCourse->title,
            $secondCourse->description,
            $thirdCourse->title,
            $thirdCourse->description,
        ]);
});

it('shows only released courses', function () {
    // Arrange
    $releasedCourse = Course::factory()->released()->create();
    $unreleasedCourse = Course::factory()->create();

    // Act & Assert
    get(route('pages.home'))
        ->assertSeeText([
            $releasedCourse->title,
        ])->assertDontSeeText([
            $unreleasedCourse->title,
        ]);

});

it('shows courses by release date', function () {
    // Arrange
    $olderCourse = Course::factory()->create(['title' => 'Course A', 'released_at' => Carbon::yesterday()]);
    $latestCourse = Course::factory()->create(['title' => 'Course B', 'released_at' => Carbon::now()]);

    // Act & Assert
    get(route('pages.home'))
        ->assertSeeTextInOrder([
            $latestCourse->title,
            $olderCourse->title,
        ]);
});

it('includes login if not logged in', function () {
    // Act & Assert
    get(route('pages.home'))
        ->assertOk()
        ->assertSeeText('Login')
        ->assertSee(route('login'));

});

it('includes logout if logged in', function () {
    // Arrange
    loginAsUser();
    // Act & Assert
    get(route('pages.home'))
        ->assertOk()
        ->assertSeeText('Log out')
        ->assertSee(route('logout'));

});

it('includes courses links', function () {
    // Arrange
    $firstCourse = Course::factory()->released()->create();
    $secondCourse = Course::factory()->released()->create();
    $thirdCourse = Course::factory()->released()->create();

    // Act &Assert
    get(route('pages.home'))
        ->assertOk()
        ->assertSee([
            route('pages.course-details', $firstCourse),
            route('pages.course-details', $secondCourse),
            route('pages.course-details', $thirdCourse),
        ]);

});

it('includes title', function () {
    // Arrange
    $expectedTitle = config('app.name') . ' - Home';

    // Act &Assert
    get(route('pages.home'))
        ->assertOk()
        ->assertSee("<title>$expectedTitle</title>", false);
});
