<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Merchant extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'address',
        'opening_hours',
        'price_range',
        'image',
    ];

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : Storage::disk('public')->url($this->image));
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MerchantMenuItem::class)->orderBy('id');
    }
}
