<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;
    protected $table = 'detail_transaksi';
    public $incrementing = false;
    public $timestamps = true;

    protected $fillable = ['kode_tr', 'QTY', 'subtotal_bayar', 'kode_menu', 'status_konfirm', 'keterangan', 'cancelled', 'created_at', 'updated_at'];

    public function Transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'kode_tr', 'kode_tr');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'kode_menu');
    }





    public static function getTotalMenuByTanggal($tanggal)
    {
        return static::where('created_at', $tanggal)->sum('QTY');
    }
}
