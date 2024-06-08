<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VersionMobile extends Model
{
    use HasFactory;


    protected $table = 'version_mobile';
    public $incrementing = true;
    public $timestamps = true;
    protected $quarded = [];
    protected $fillable = ["version_number","keterangan",'created_at', 'updated_at'];
}
