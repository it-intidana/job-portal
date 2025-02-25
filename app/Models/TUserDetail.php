<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TUserDetail extends Model
{
    use HasFactory;

    protected $table = 't_user_details';
    protected $primaryKey = 'tsd_id';
    public $timestamps = true;

    protected $fillable = [
        'tsd_user_id',
        'tsd_join_notice',
        'tsd_umur',
        'tsd_gender',
        'tsd_education',
        'tsd_experience',
        'tsd_salary',
        'tsd_summary',
        'tsd_alamat',
    ];
}
