<?php

namespace App\Models;

use Database\Factories\BlockFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('block', key: 'id')]
#[Fillable(['name', 'description', 'status'])]
class Block extends Model
{
    use HasFactory;
    public function Place(): HasMany 
    {
        return $this->hasMany(place::class);
    }
}
