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
        return self::select(
            'm_job.*',
            'p_job.pc_descrip as job_type',
            'loc.pc_descrip as location',
        )
            ->leftJoin('p_common as p_job', 'p_job.pc_fieldcd', '=', 'm_job.mj_type_job')
            ->leftJoin('p_common as loc', 'loc.pc_fieldcd', '=', 'm_job.mj_location')
            ->whereNull('m_job.mj_deleted_at')
            ->orderBy('m_job.mj_status', 'asc')
            ->orderBy('mj_id', 'desc')
            ->get();
    }

    public static function getAllJobActive()
    {
        return self::select(
            'm_job.*',
            'p_job.pc_descrip as job_type',
            'loc.pc_descrip as location',
            'cat.pc_descrip as category'
        )
            ->leftJoin('p_common as p_job', 'p_job.pc_fieldcd', '=', 'm_job.mj_type_job')
            ->leftJoin('p_common as loc', 'loc.pc_fieldcd', '=', 'm_job.mj_location')
            ->leftJoin('p_common as cat', 'cat.pc_fieldcd', '=', 'm_job.mj_category')
            ->whereNull('m_job.mj_deleted_at')
            ->where('m_job.mj_status', 1)
            ->orderBy('m_job.mj_id', 'desc');
    }

    public static function getJobById($id)
    {
        return self::where('m_job.mj_id', $id)
            ->leftJoin('p_common as p_job', 'p_job.pc_fieldcd', '=', 'm_job.mj_type_job')
            ->leftJoin('p_common as loc', 'loc.pc_fieldcd', '=', 'm_job.mj_location')
            ->leftJoin('p_common as cat', 'cat.pc_fieldcd', '=', 'm_job.mj_category')
            ->whereNull('m_job.mj_deleted_at')
            ->select(
                'm_job.*',
                'p_job.pc_descrip as job_type',
                'loc.pc_descrip as location',
                'cat.pc_descrip as category'
            )
            ->first();
    }

    public static function getAllJobReport()
    {
        return self::select(
            'm_job.*',
            'p_job.pc_descrip as job_type',
            'loc.pc_descrip as location',
        )
            ->leftJoin('p_common as p_job', 'p_job.pc_fieldcd', '=', 'm_job.mj_type_job')
            ->leftJoin('p_common as loc', 'loc.pc_fieldcd', '=', 'm_job.mj_location')
            ->whereNull('m_job.mj_deleted_at')
            ->orderBy('m_job.mj_status', 'asc')
            ->orderBy('mj_id', 'desc')
            ->whereNot('mj_status', 0)
            ->get();
    }
}
