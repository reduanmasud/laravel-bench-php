<?php

use App\Models\Todo;
use Inertia\Testing\AssertableInertia as Assert;

test('the home page names the runtime', function () {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Home')->where('runtime', 'Laravel PHP'));
});

test('todos are listed', function () {
    Todo::factory()->count(3)->create();

    $this->get('/todos')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Todos/Index')->has('todos', 3));
});

test('a todo can be added', function () {
    $this->post('/todos', ['title' => 'Record the video'])->assertRedirect('/todos');

    $this->assertDatabaseHas('todos', ['title' => 'Record the video', 'completed_at' => null]);
});

test('a todo needs a title', function () {
    $this->from('/todos')->post('/todos', ['title' => ''])->assertRedirect('/todos')->assertInvalid('title');

    $this->assertDatabaseEmpty('todos');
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
