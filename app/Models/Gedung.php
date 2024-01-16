<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gedung extends Model
{
    use HasFactory;
    protected $table = 'gedung';
    protected $primaryKey = 'id_gedung';
    public $incrementing = true;
    public $timestamps = true;
    protected $quarded = [];
    protected $guarded = ["id_gedung"];
    protected $fillable = ["nama_gedung","lattitude","longtitude",'created_at', 'updated_at'];
}
