<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Popup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'popup_image',
        'popup_link',
        'page_target',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get human-readable page target label.
     */
    public function getTargetLabelAttribute()
    {
        return match ($this->page_target) {
            'home' => 'Homepage Only',
            'shop' => 'Shop/Products Page Only',
            'checkout' => 'Cart/Checkout Page Only',
            default => 'All Pages',
        };
    }
}
