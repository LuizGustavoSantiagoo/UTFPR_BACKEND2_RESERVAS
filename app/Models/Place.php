<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('place', key: 'id')]
#[Fillable(['block_id', 'parent_id', 'name', 'type', 'description', 'capacity', 'min_advance_minutes', 'max_advance_days', 'max_slots_per_reservation', 'created_by', 'is_reservable', 'is_active'])]
class Place extends Model
{
    use HasFactory;

    public function scopePlace($query)
    {
        return $query->whereNull('parent_id');
    }

    public function Block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(PlacePhoto::class);
    }

    public function addPhotos(array $files): void
    {
        foreach ($files as $file) {
            $this->photos()->create([
                'original_name' => $file->getClientOriginalName(),
                'path' => $file->store('places', 'public'),
            ]);
        }
    }
}
