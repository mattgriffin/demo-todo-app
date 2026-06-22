<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Folder extends Model
{
    protected $fillable = ['name', 'color', 'sort_order'];

    public function todoLists(): HasMany
    {
        return $this->hasMany(TodoList::class)->orderBy('sort_order');
    }

    public function todoItems(): HasManyThrough
    {
        return $this->hasManyThrough(TodoItem::class, TodoList::class);
    }
}
