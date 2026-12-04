<?php

namespace Dabasi\Directory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ListingCategory extends Model
{
    protected $table = 'dabasi_listing_categories';

    protected $fillable = ['parent_id', 'name', 'name_en', 'slug', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function listings(): HasMany
    {
        return $this->hasMany(BusinessListing::class, 'category_id');
    }
}
