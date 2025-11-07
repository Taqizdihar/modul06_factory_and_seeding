<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Perpustakaan extends Model {
    use HasFactory;

    protected $fillable = ['nama', 'alamat', 'kota'];

    public function bukus() {
        return $this->hasMany(Buku::class);
    }
}
