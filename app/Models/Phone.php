<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Phone extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_phone';

    protected $fillable = [
        'phone_brand',
        'phone_model',
        'phone_price',
        'phone_display_size',
        'phone_is_smartphone',
        'barcode',
        'fk_category_phone'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'fk_category_phone', 'id');
    }
}
