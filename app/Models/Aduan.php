<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aduan extends Model
{
protected $fillable = [
    'judul',
    'deskripsi',
    'kategori_id',
    'lokasi',
    'foto',
    'status',
    'tanggapan',
    'user_id'
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function kategori()
{
    return $this->belongsTo(Kategori::class);
}
}
