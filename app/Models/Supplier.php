<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['nama', 'telepon', 'alamat'];

    public function transactions()
    {
    return $this->hasMany(Transaction::class);
    }
}
