<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TLogEmail extends Model
{
    use HasFactory;
    protected $table = 't_log_email';
    protected $primaryKey = 'tle_id';
    public $timestamps = true;

    protected $fillable = [
        'tle_useride',
        'tle_keterangan',
        'tle_code',
    ];
}
