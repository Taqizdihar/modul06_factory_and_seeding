<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model {
    use HasFactory;

    protected $fillable = ['perpustakaan_id', 'judul', 'pengarang', 'tahun_terbit'];

    public function perpustakaan(){
        return $this->belongsTo(Perpustakaan::class);
    }
}
