<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'seller_id',
        'category_id',
        'nama_produk',
        'deskripsi',
        'kondisi',
        'harga_awal',
        'stok',
        'is_negotiable',
        'metode_penyerahan',
        'pernyataan_jujur',
        'status',
        'is_demo',
        'alasan_penolakan',
    ];

    protected $casts = [
        'is_negotiable'    => 'boolean',
        'pernyataan_jujur' => 'boolean',
        'is_demo'          => 'boolean',
        'harga_awal'       => 'decimal:2',
    ];

    // Relasi
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class, 'product_id')->where('is_primary', true);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function negotiations()
    {
        return $this->hasMany(Negotiation::class, 'product_id');
    }

    // Helper
    public function isTersedia(): bool
    {
        return $this->status === 'tersedia';
    }

    public function isDapatNego(): bool
    {
        return $this->is_negotiable;
    }

    public function catalogPlaceholderIcon(): string
    {
        return match ($this->category?->parent?->nama) {
            'Perlengkapan Kuliah' => '📚',
            'Elektronik dan Aksesori' => '💻',
            'Fashion dan Aksesori' => '🎒',
            'Kebutuhan Kamar Kos' => '🪑',
            'Rumah Tangga dan Dapur' => '🍳',
            'Olahraga dan Hobi' => '⚽',
            'Kendaraan dan Aksesori' => '🚲',
            default => '📦',
        };
    }

        public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'product_id');
    }
}