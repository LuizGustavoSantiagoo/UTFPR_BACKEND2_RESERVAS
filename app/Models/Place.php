<?php

namespace App\Models;

use Database\Factories\PlaceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;

/**
 * @property int $id
 * @property int $block_id
 * @property int|null $parent_id
 * @property string $name
 * @property string $type
 */
#[Table('place', key: 'id')]
#[Fillable(['block_id', 'parent_id', 'name', 'type', 'description', 'capacity', 'min_advance_minutes', 'max_advance_days', 'max_slots_per_reservation', 'created_by', 'is_reservable', 'is_active'])]
class Place extends Model
{
    /** @use HasFactory<PlaceFactory> */
    use HasFactory;

    /**
     * @param  Builder<Place>  $query
     * @return Builder<Place>
     */
    public function scopePlace(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /** @return BelongsTo<Block, $this> */
    public function Block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    /** @return HasMany<PlacePhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(PlacePhoto::class);
    }

    /** @param array<int, UploadedFile> $files */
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
