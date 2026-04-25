<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'brand', 'model', 'year', 'serial_number', 'type', 'preferred_unit', 'color', 'pickups', 'bridge_type', 'photo_path', 'notes'])]
class Guitar extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function setups(): HasMany
    {
        return $this->hasMany(Setup::class)->orderBy('date', 'desc');
    }
}
