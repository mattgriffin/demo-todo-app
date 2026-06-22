<?php

namespace App\Http\Controllers;

use App\Models\TodoItem;
use Illuminate\Http\Request;

class TodoItemController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'todo_list_id' => 'required|exists:todo_lists,id',
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'priority' => 'sometimes|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $validated['sort_order'] = TodoItem::where('todo_list_id', $validated['todo_list_id'])->max('sort_order') + 1;

        TodoItem::create($validated);

        return redirect()->back()->with('success', 'Item added.');
    }

    public function update(Request $request, TodoItem $item)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'priority' => 'sometimes|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $item->update($validated);

        return redirect()->back()->with('success', 'Item updated.');
    }

    public function destroy(TodoItem $item)
    {
        $item->delete();

        return redirect()->back()->with('success', 'Item deleted.');
    }

    public function toggleComplete(TodoItem $item)
    {
        $item->update([
            'is_completed' => !$item->is_completed,
            'completed_at' => !$item->is_completed ? now() : null,
        ]);

        return redirect()->back();
    }
}
