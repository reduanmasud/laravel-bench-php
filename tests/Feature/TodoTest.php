<?php

use App\Models\Todo;
use Inertia\Testing\AssertableInertia as Assert;

test('the home page names the runtime', function () {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Home')->where('runtime', 'Laravel PHP'));
});

test('the todos table is seeded', function () {
    expect(Todo::count())->toBe(Todo::SEED_COUNT)
        ->and(Todo::whereNotNull('completed_at')->count())->toBe(3333)
        ->and(Todo::find(1)->title)->toBe('Early cleanup 1');
});

test('the list shows the newest todos', function () {
    $todo = Todo::factory()->create(['title' => 'Record the video']);

    $this->get('/todos')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Todos/Index')
            ->where('search', '')
            ->has('todos', Todo::PAGE_SIZE)
            ->where('todos.0.id', $todo->id));
});

test('todos can be searched by title', function () {
    Todo::factory()->create(['title' => 'Record the video']);

    $this->get('/todos?search=the+video')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('search', 'the video')
            ->has('todos', 1)
            ->where('todos.0.title', 'Record the video'));
});

test('a search shows the newest matching todos', function () {
    $this->get('/todos?search=invoice')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('todos', Todo::PAGE_SIZE)
            ->where('todos.0.title', 'Hard invoice 9997'));
});

test('a todo can be added', function () {
    $this->post('/todos', ['title' => 'Record the video'])->assertRedirect('/todos');

    $this->assertDatabaseHas('todos', ['title' => 'Record the video', 'completed_at' => null]);
});

test('a todo needs a title', function () {
    $this->from('/todos')->post('/todos', ['title' => ''])->assertRedirect('/todos')->assertInvalid('title');

    $this->assertDatabaseCount('todos', Todo::SEED_COUNT);
});

test('a todo can be completed and reopened', function () {
    $todo = Todo::factory()->create();

    $this->post("/todos/{$todo->id}/completion")->assertRedirect('/todos');
    expect($todo->fresh()->completed_at)->not->toBeNull();

    $this->delete("/todos/{$todo->id}/completion")->assertRedirect('/todos');
    expect($todo->fresh()->completed_at)->toBeNull();
});

test('a todo can be deleted', function () {
    $todo = Todo::factory()->create();

    $this->delete("/todos/{$todo->id}")->assertRedirect('/todos');

    $this->assertModelMissing($todo);
});

test('a missing todo is not found', function () {
    $this->delete('/todos/999999')->assertNotFound();
});
