<?php

namespace Dabasi\Directory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Customer\Models\Customer;

class BusinessListing extends Model
{
    protected $table = 'dabasi_business_listings';

    protected $fillable = [
        'public_id', 'category_id', 'owner_customer_id', 'name', 'description',
        'country_code', 'city', 'region', 'address', 'phone', 'whatsapp',
        'website', 'timezone', 'status', 'moderation_note', 'approved_at',
    ];

    protected function casts(): array
    {
        return ['approved_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ListingCategory::class, 'category_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'owner_customer_id');
    }
}
