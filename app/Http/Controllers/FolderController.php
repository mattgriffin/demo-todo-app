<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\TodoList;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FolderController extends Controller
{
    public function index(Request $request)
    {
        $folders = Folder::withCount(['todoLists', 'todoItems'])
            ->with(['todoLists' => function ($query) {
                $query->withCount(['todoItems', 'todoItems as completed_items_count' => function ($q) {
                    $q->where('is_completed', true);
                }]);
            }])
            ->orderBy('sort_order')
            ->get();

        $selectedFolderId = $request->query('folder');
        $selectedListId = $request->query('list');

        $selectedList = null;
        if ($selectedListId) {
            $selectedList = TodoList::with(['todoItems', 'folder'])
                ->withCount(['todoItems', 'todoItems as completed_items_count' => function ($q) {
                    $q->where('is_completed', true);
                }])
                ->find($selectedListId);
        }

        return Inertia::render('Index', [
            'folders' => $folders,
            'selectedFolderId' => $selectedFolderId ? (int) $selectedFolderId : null,
            'selectedList' => $selectedList,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'sometimes|string|max:7',
        ]);

        $validated['sort_order'] = Folder::max('sort_order') + 1;

        Folder::create($validated);

        return redirect()->back()->with('success', 'Folder created.');
    }

    public function update(Request $request, Folder $folder)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'sometimes|string|max:7',
        ]);

        $folder->update($validated);

        return redirect()->back()->with('success', 'Folder updated.');
    }

    public function destroy(Folder $folder)
    {
        $folder->delete();

        return redirect()->route('folders.index')->with('success', 'Folder deleted.');
    }
}
