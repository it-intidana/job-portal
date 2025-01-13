<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TFiles extends Model
{
    use HasFactory;

    protected $table = 't_files';
    protected $primaryKey = 'tf_id';
    public $timestamps = true;

    protected $fillable = [
        'tf_user_id',
        'tf_filename',
        'tf_url',
        'tf_deleted_at',
    ];
}
