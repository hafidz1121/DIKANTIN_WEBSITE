<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalLiburKantin extends Model
{
    use HasFactory;
    protected $table = 'jadwalliburkantin';
    protected $primaryKey = 'id_jadwal';
    public $incrementing = true;
    public $timestamps = true;
    protected $quarded = [];
    // protected $fillable = 'nama';

    protected $fillable = ['keterangan', 'tanggal_awal', 'tanggal_akhir'];
}
