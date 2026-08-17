<?php

namespace App\Models;

use App\Enums\Priority;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'description', 'completed', 'due_date', 'priority'])]
class Task extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
            'due_date' => 'date',
            'priority' => Priority::class,
        ];
    }

    public function isOverdue(): bool
    {
        return ! $this->completed
            && $this->due_date !== null
            && $this->due_date->isBefore(now()->startOfDay());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
