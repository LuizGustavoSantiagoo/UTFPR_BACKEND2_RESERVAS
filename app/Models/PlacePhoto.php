<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('place_photo')]
#[Fillable(['path', 'original_name', 'place_id'])]
class PlacePhoto extends Model
{
    use HasFactory;

    public function Place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }
}
