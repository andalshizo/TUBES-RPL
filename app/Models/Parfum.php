<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parfum extends Model
{
    protected $table = 'parfum';
    protected $primaryKey = 'id_parfum';

    protected $fillable = ['id_admin', 'nama_parfum', 'kategori_aroma', 'harga', 'stok_parfum', 'foto'];

    protected $appends = ['foto_url'];

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->foto) : null;
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'id_parfum');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_parfum');
    }
}
