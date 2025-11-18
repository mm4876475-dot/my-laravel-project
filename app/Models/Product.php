<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // ✅ أضف الأعمدة المسموح بتعبئتها
    protected $fillable = [
        'name',
        'price',
        'count',
        'section_id',
        'description',
        'image', // ← أضف العمود ده هنا
    ];

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function images()
    {
        return $this->hasMany(ProductPhoto::class);
    }
}
