<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TodoList extends Model
{
    protected $fillable = ['folder_id', 'name', 'description', 'sort_order'];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function todoItems(): HasMany
    {
        return $this->hasMany(TodoItem::class)->orderBy('sort_order');
    }
}
