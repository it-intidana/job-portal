<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TImages extends Model
{
    use HasFactory;

    protected $table = 't_images';
    protected $primaryKey = 'ti_id';
    public $timestamps = true;

    protected $fillable = [
        'ti_user_id',
        'ti_image',
        'ti_url',
        'ti_deleted_at',
    ];
}
