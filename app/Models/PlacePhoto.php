<?php

namespace App\Models;

use Database\Factories\PlacePhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $place_id
 * @property string $path
 * @property string $original_name
 */
#[Table('place_photo')]
#[Fillable(['path', 'original_name', 'place_id'])]
class PlacePhoto extends Model
{
    /** @use HasFactory<PlacePhotoFactory> */
    use HasFactory;

    /** @return BelongsTo<Place, $this> */
    public function Place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }
}
