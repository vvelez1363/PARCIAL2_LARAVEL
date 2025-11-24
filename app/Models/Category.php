<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;
     protected $fillable = [
        'name',
        'description',
        'level',
        'status'
    ];

    public function phones(): HasMany
    {
        return $this->hasMany(Phone::class, 'fk_category_phone', 'id');
    }
}
