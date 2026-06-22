<?php

use App\Http\Controllers\FolderController;
use App\Http\Controllers\TodoListController;
use App\Http\Controllers\TodoItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FolderController::class, 'index'])->name('folders.index');

Route::resource('folders', FolderController::class)->except(['index', 'create', 'show', 'edit']);

Route::resource('lists', TodoListController::class)->except(['index', 'create', 'show', 'edit']);

Route::resource('items', TodoItemController::class)->except(['index', 'create', 'show', 'edit']);
Route::patch('items/{item}/toggle', [TodoItemController::class, 'toggleComplete'])->name('items.toggle');
