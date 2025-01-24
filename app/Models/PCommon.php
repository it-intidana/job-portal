<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PCommon extends Model
{
    use HasFactory;

    protected $table = 'p_common';
    protected $primaryKey = '';
    public $timestamps = true;

    protected $fillable = [
        'pc_fieldcd',
        'pc_fieldnm',
        'pc_descrip',
    ];
}
