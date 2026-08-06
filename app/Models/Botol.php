<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Botol extends Model
{
    protected $table = 'botol';
    protected $primaryKey = 'id_botol';

    protected $fillable = ['id_admin', 'ukuran_botol', 'harga_botol', 'stok_botol', 'foto'];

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
        return $this->hasMany(Keranjang::class, 'id_botol');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_botol');
    }
}
