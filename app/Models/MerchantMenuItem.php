<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantMenuItem extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
    ];

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? asset($this->image)
            : asset('images/placeholder.svg'));
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }
}
