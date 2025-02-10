<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MJob extends Model
{
    use HasFactory;

    protected $table = 'm_job';
    protected $primaryKey = 'mj_id';
    public $timestamps = true;

    protected $fillable = [
        'mj_title',
        'mj_location',
        'mj_type_job',
        'mj_gaji_start',
        'mj_gaji_end',
        'mj_gaji_show',
        'mj_category',
        'mj_experience',
        'mj_start_date',
        'mj_end_date',
        'mj_status',
        'mj_description',
        'mj_responsibility',
        'mj_kualifikasi',
        'mj_benefits',
        'mj_useride',
        'mj_userupde',
        'mj_deleted_at',
    ];
    
    public static function getAllJob()
    {
        return self::all()->where('mj_deleted_at', null);
    }
}
