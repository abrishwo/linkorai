<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BrandIdentity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'category_id',
        'mission',
        'vision',
        'values',
        'status',
        'brand_guidelines',
        'color_palette',
        'typography',
        'logo_variations',
        'imagery_style',
        'tone_of_voice',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
