<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    //
    use InteractsWithMedia;

    protected $fillable = [
            'product_name',
            'product_code',
            'price',
            'tanggal_masuk',
            'quantity',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('product_images') // sama persis dgn yang di Resource
            ->useDisk('public') // pastikan disk "public" sudah ada di config/filesystems.php
            ->singleFile(); // opsional: kalau cuma 1 gambar per produk
    }


}