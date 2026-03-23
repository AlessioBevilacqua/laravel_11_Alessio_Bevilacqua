<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'img',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->img) {
            return null;
        }

        $path = Str::startsWith($this->img, 'public/') ? Str::after($this->img, 'public/') : $this->img;

        return Storage::url($path);
    }
}
