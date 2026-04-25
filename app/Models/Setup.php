<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['guitar_id', 'user_id', 'date', 'measurements_before', 'measurements_after', 'work_done', 'notes'])]
class Setup extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'measurements_before' => 'array',
            'measurements_after' => 'array',
        ];
    }

    public function guitar(): BelongsTo
    {
        return $this->belongsTo(Guitar::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
