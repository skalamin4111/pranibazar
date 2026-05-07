<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'user_id',
        'farmer_id',
        'unique_id',
        'category_id',
        'location_id',
        'title',
        'slug',
        'breed',
        'age_years',
        'age_months',
        'weight_kg',
        'price',
        'description',
        'phone',
        'whatsapp',
        'status',
        'views',
        'size',
        'body_color',
        'health_condition',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'weight_kg' => 'decimal:2',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function images()
    {
        return $this->hasMany(AnimalImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(AnimalImage::class)->where('is_primary', true);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeForCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Helpers
    public function getFormattedPriceAttribute(): string
    {
        return '৳ ' . number_format((float) $this->price, 0);
    }

    public function getAgeStringAttribute(): string
    {
        $parts = [];
        if ($this->age_years > 0) $parts[] = $this->age_years . ' Year' . ($this->age_years > 1 ? 's' : '');
        if ($this->age_months > 0) $parts[] = $this->age_months . ' Month' . ($this->age_months > 1 ? 's' : '');
        return implode(' ', $parts) ?: 'N/A';
    }

    public function getWhatsappUrlAttribute(): string
    {
        $number = preg_replace('/[^0-9]/', '', $this->whatsapp ?? $this->phone);
        if (str_starts_with($number, '0')) {
            $number = '88' . $number;
        }
        $message = urlencode("Hello, I'm interested in your listing: {$this->title} on PraniBazar.");
        return "https://wa.me/{$number}?text={$message}";
    }
}
