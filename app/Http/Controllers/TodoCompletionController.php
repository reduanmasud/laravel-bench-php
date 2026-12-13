<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\RedirectResponse;

class TodoCompletionController extends Controller
{
    public function store(Todo $todo): RedirectResponse
    {
        $todo->update(['completed_at' => now()]);

        return to_route('todos.index');
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->update(['completed_at' => null]);

        return to_route('todos.index');
    }
}
