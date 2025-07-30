<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;
    protected $table = 'universitas';
    protected $primaryKey = 'univ_id';
    public $timestamps = true;

    protected $fillable = [
        'nama_universitas',
    ];
}
