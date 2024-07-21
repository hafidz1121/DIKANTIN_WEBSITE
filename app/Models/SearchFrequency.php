<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchFrequency extends Model
{
    use HasFactory;
    protected $table = 'search_frequencies';
    protected $fillable = ['search_term', 'frequency', 'last_searched'];
    public $timestamps = true;
}
