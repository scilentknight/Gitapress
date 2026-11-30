<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    
    public function books()
    {
        return $this->hasMany(Book::class);
    }
    
    public function audios()
    {
        return $this->hasMany(Audio::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    
}
