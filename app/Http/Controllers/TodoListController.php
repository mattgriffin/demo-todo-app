<?php

namespace App\Http\Controllers;

use App\Models\TodoList;
use Illuminate\Http\Request;

class TodoListController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'folder_id' => 'required|exists:folders,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['sort_order'] = TodoList::where('folder_id', $validated['folder_id'])->max('sort_order') + 1;

        TodoList::create($validated);

        return redirect()->back()->with('success', 'List created.');
    }

    public function update(Request $request, TodoList $list)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $list->update($validated);

        return redirect()->back()->with('success', 'List updated.');
    }

    public function destroy(TodoList $list)
    {
        $folderId = $list->folder_id;
        $list->delete();

        return redirect()->route('folders.index', ['folder' => $folderId])->with('success', 'List deleted.');
    }
}
