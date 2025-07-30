<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Majors extends Model
{
    use HasFactory;
    protected $table = 'jurusan';
    protected $primaryKey = 'jurusan_id';
    public $timestamps = true;

    protected $fillable = [
        'nama_jurusan',
    ];
}
