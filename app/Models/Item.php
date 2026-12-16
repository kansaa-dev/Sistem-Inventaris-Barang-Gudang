<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['category_id','kode','nama','satuan','stok','stok_minimum','foto'];

    public function category()
    {
    return $this->belongsTo(Category::class);
    }

    public function details()
    {
    return $this->hasMany(TransactionDetail::class);
    }

// dipakai untuk dashboard "stok menipis"
    public function scopeStokMenipis($query)
    {
    return $query->whereColumn('stok', '<=', 'stok_minimum');
    }
}
