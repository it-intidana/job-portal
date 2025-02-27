<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TJobApply extends Model
{
    use HasFactory;
    protected $table = 't_job_apply';
    protected $primaryKey = 'tja_id';
    public $timestamps = true;

    protected $fillable = [
        'tja_job_id',
        'tja_user_id',
        'tja_progress',
        'tja_deleted_at'
    ];

    public static function getAllCandidate()
    {
        return self::select(
            't_job_apply.*',
            'm_job.*',
            'm_users.mu_name',
            'm_users.mu_email',
            'm_users.mu_mobile',
            't_user_details.*',
            'edu.pc_descrip as education',
            'exp.pc_descrip as experience',
            'notice.pc_descrip as join_notice',
            't_images.ti_url as profile_image',
            't_files.tf_url as file_url'
        )
            ->leftJoin('m_job', 'm_job.mj_id', '=', 't_job_apply.tja_job_id')
            ->leftJoin('m_users', 'm_users.mu_id', '=', 't_job_apply.tja_user_id')
            ->leftJoin('t_user_details', 't_user_details.tsd_user_id', '=', 'm_users.mu_id')
            ->leftJoin('p_common as edu', 'edu.pc_fieldcd', '=', 't_user_details.tsd_education')
            ->leftJoin('p_common as exp', 'exp.pc_fieldcd', '=', 't_user_details.tsd_experience')
            ->leftJoin('p_common as notice', 'notice.pc_fieldcd', '=', 't_user_details.tsd_join_notice')
            ->leftJoin('t_images', 't_images.ti_user_id', '=', 'm_users.mu_id')
            ->leftJoin('t_files', 't_files.tf_user_id', '=', 'm_users.mu_id')
            ->whereNull('t_job_apply.tja_deleted_at')
            ->orderBy('t_job_apply.tja_id', 'asc')
            ->get()
            ->map(function ($item) {
                $item->formatted_salary = number_format($item->tsd_salary, 0, ',', '.');
                $item->profile_image_url = $item->profile_image ? asset('images/profile/' . $item->profile_image) : asset('images/default-profile.png');
                return $item;
            });
    }
}
