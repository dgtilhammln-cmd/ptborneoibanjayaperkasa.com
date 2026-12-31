<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class Service extends Model
{
    protected $fillable = [
        'service_category_id', 'name', 'slug', 'short_desc', 'description', 'image', 'brochure', 'og_image', 'gallery',
        'specifications', 'faqs',
        'price', 'rating', 'sold_count', 'shopee_link', 'tokopedia_link', 'tiktok_link',
        'icon', 'order', 'is_active', 'show_in_catalog',
        'meta_title', 'meta_desc', 'meta_keywords',
        'search_aliases', 'business_scenarios',
    ];

    protected $casts = [
        'is_active'          => 'boolean',
        'show_in_catalog'    => 'boolean',
        'order'              => 'integer',
        'price'              => 'float',
        'rating'             => 'float',
        'gallery'            => 'array',
        'specifications'     => 'array',
        'faqs'               => 'array',
        'business_scenarios' => 'array',
    ];

    public function getFormattedPriceAttribute(): ?string
    {
        return $this->price !== null && $this->price > 0 
            ? 'Rp ' . number_format($this->price, 0, ',', '.') 
            : null;
    }

    public function getFormattedRatingAttribute(): ?string
    {
        return $this->rating !== null && $this->rating > 0 
            ? number_format($this->rating, 1) 
            : null;
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function isJasa(): bool
    {
        $cat = $this->category;
        if (!$cat) {
            return false;
        }
        if (str_starts_with((string) $cat->slug, 'jasa-')) {
            return true;
        }
        return $cat->parent && $cat->parent->slug === 'jasa';
    }

    public function getDetailUrlAttribute(): string
    {
        return $this->isJasa()
            ? route('services.show', $this->slug)
            : route('products.show', $this->slug);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
        static::saved(function () {
            Cache::forget('sitemap_xml_content');
        });
        static::deleted(function () {
            Cache::forget('sitemap_xml_content');
        });
    }

    public function scopeActive(Builder $query): Builder { return $query->where('is_active', true); }
    public function scopeCatalog(Builder $query): Builder { return $query->where('show_in_catalog', true); }
    public function scopeOrdered(Builder $query): Builder { return $query->orderBy('order')->orderBy('id'); }

    /**
     * Resolve custom generated HD transparent studio PNG 1-to-1 by exact matching product slug only.
     * Other products use their own unique product image from storage.
     */
    public function getHdStudioPngPath(): ?string
    {
        $autoHdPath = "images/catalog-hd/{$this->slug}.png";
        if (file_exists(public_path($autoHdPath))) {
            return $autoHdPath;
        }

        $exactMap = [
            'jasa-potong-plat-material-logam'       => 'images/services/jasa-potong.webp',
            'jasa-plong-punching-komponen-logam'    => 'images/services/jasa-plong.webp',
            'jasa-tekuk-bending-plat-besi'          => 'images/services/jasa-tekuk.webp',
            'jasa-swaging-tiruskan-ujung-pipa'      => 'images/services/jasa-swaging.webp',
        ];

        return $exactMap[$this->slug] ?? null;
    }

    public function getImageUrlAttribute(): string
    {
        $pngPath = $this->getHdStudioPngPath();
        if ($pngPath) {
            $fullPath = public_path($pngPath);
            if (file_exists($fullPath)) {
                return asset($pngPath) . '?v=' . filemtime($fullPath);
            }
        }
        if ($this->image) {
            if (str_starts_with((string) $this->image, 'http')) {
                return $this->image;
            }
            if (str_starts_with(ltrim((string) $this->image, '/'), 'images/')) {
                return asset(ltrim((string) $this->image, '/'));
            }
            return asset('storage/' . ltrim((string) $this->image, '/'));
        }
        $logo = \App\Models\Setting::get('logo');
        if (!empty($logo) && file_exists(public_path('storage/' . ltrim((string) $logo, '/')))) {
            return asset('storage/' . ltrim((string) $logo, '/'));
        }
        if (file_exists(public_path('images/logo-ptbijp.png'))) {
            return asset('images/logo-ptbijp.png');
        }
        return asset('favicon.png');
    }
    public function getAltTextAttribute($v): string
    {
        $comp = \App\Models\Setting::get('company_name', config('app.name'));
        return $v ?: $this->name . ' - ' . $comp;
    }
    public function getOgImageUrlAttribute(): string
    {
        if ($this->og_image) {
            return str_starts_with((string) $this->og_image, 'http')
                ? $this->og_image
                : asset('storage/' . ltrim((string) $this->og_image, '/'));
        }
        if ($this->image) {
            if (str_starts_with((string) $this->image, 'http')) {
                return $this->image;
            }
            if (str_starts_with(ltrim((string) $this->image, '/'), 'images/')) {
                return asset(ltrim((string) $this->image, '/'));
            }
            return asset('storage/' . ltrim((string) $this->image, '/'));
        }
        return $this->image_url;
    }
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];
        if ($this->image) {
            $urls[] = str_starts_with((string) $this->image, 'http')
                ? $this->image
                : asset('storage/' . ltrim((string) $this->image, '/'));
        }
        if (is_array($this->gallery)) {
            foreach ($this->gallery as $img) {
                $url = str_starts_with((string) $img, 'http')
                    ? $img
                    : asset('storage/' . ltrim((string) $img, '/'));
                if (!in_array($url, $urls, true)) {
                    $urls[] = $url;
                }
            }
        }
        return $urls;
    }
    public function getSecondaryImageUrlAttribute(): ?string
    {
        return null;
    }
    public function getMetaTitleAttribute($v): string
    {
        return $v ?: $this->name . ' | ' . \App\Models\Setting::get('company_name', config('app.name'));
    }
    public function getMetaDescAttribute($v): string
    {
        return $v ?: Str::limit(strip_tags($this->short_desc ?? $this->description ?? ''), 155);
    }
    public function getUrlAttribute(): string
    {
        return route('products.show', $this->slug);
    }
}
