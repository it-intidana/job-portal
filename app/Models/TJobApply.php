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
        'tja_active',
        'tja_userupde',
        'tja_deleted_at'
    ];

    public static function getAllCandidate($id, $progress, $active)
    {
        $query = self::select(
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
            't_files.tf_url as file_url',
            'p_job.pc_descrip as job_type',
            'loc.pc_descrip as location',
            'cat.pc_descrip as category',
            'universitas.nama_universitas as universitas',
            'jurusan.nama_jurusan as jurusan'
        )
            ->leftJoin('m_job', 'm_job.mj_id', '=', 't_job_apply.tja_job_id')
            ->leftJoin('m_users', 'm_users.mu_id', '=', 't_job_apply.tja_user_id')
            ->leftJoin('t_user_details', 't_user_details.tsd_user_id', '=', 'm_users.mu_id')
            ->leftJoin('p_common as edu', 'edu.pc_fieldcd', '=', 't_user_details.tsd_education')
            ->leftJoin('p_common as exp', 'exp.pc_fieldcd', '=', 't_user_details.tsd_experience')
            ->leftJoin('p_common as notice', 'notice.pc_fieldcd', '=', 't_user_details.tsd_join_notice')
            ->leftJoin('p_common as p_job', 'p_job.pc_fieldcd', '=', 'm_job.mj_type_job')
            ->leftJoin('p_common as loc', 'loc.pc_fieldcd', '=', 'm_job.mj_location')
            ->leftJoin('p_common as cat', 'cat.pc_fieldcd', '=', 'm_job.mj_category')
            ->leftJoin('universitas', 'universitas.univ_id', '=', 't_user_details.tsd_university')
            ->leftJoin('jurusan', 'jurusan.jurusan_id', '=', 't_user_details.tsd_major')
            ->leftJoin('t_images', 't_images.ti_user_id', '=', 'm_users.mu_id')
            ->leftJoin('t_files', 't_files.tf_user_id', '=', 'm_users.mu_id')
            ->whereNull('t_job_apply.tja_deleted_at')
            ->where('mj_id', $id);

        if (is_array($progress)) {
            $query->whereIn('tja_progress', $progress);
        } else {
            $query->where('tja_progress', $progress);
        }

        $query->where('tja_active', $active);

        return $query->orderBy('t_job_apply.tja_id', 'asc')->get()->map(function ($item) {
            $item->formatted_salary = number_format($item->tsd_salary, 0, ',', '.');
            $item->profile_image_url = $item->profile_image ? asset('images/profile/' . $item->profile_image) : asset('images/default-profile.png');
            return $item;
        });
    }

    public static function getCandidateById($id)
    {
        $candidate = self::select(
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
            't_files.tf_url as file_url',
            'p_job.pc_descrip as job_type',
            'loc.pc_descrip as location',
            'cat.pc_descrip as category',
            'universitas.nama_universitas as universitas',
            'jurusan.nama_jurusan as jurusan'
        )
            ->leftJoin('m_job', 'm_job.mj_id', '=', 't_job_apply.tja_job_id')
            ->leftJoin('m_users', 'm_users.mu_id', '=', 't_job_apply.tja_user_id')
            ->leftJoin('t_user_details', 't_user_details.tsd_user_id', '=', 'm_users.mu_id')
            ->leftJoin('p_common as edu', 'edu.pc_fieldcd', '=', 't_user_details.tsd_education')
            ->leftJoin('p_common as exp', 'exp.pc_fieldcd', '=', 't_user_details.tsd_experience')
            ->leftJoin('p_common as notice', 'notice.pc_fieldcd', '=', 't_user_details.tsd_join_notice')
            ->leftJoin('p_common as p_job', 'p_job.pc_fieldcd', '=', 'm_job.mj_type_job')
            ->leftJoin('p_common as loc', 'loc.pc_fieldcd', '=', 'm_job.mj_location')
            ->leftJoin('p_common as cat', 'cat.pc_fieldcd', '=', 'm_job.mj_category')
            ->leftJoin('universitas', 'universitas.univ_id', '=', 't_user_details.tsd_university')
            ->leftJoin('jurusan', 'jurusan.jurusan_id', '=', 't_user_details.tsd_major')
            ->leftJoin('t_images', 't_images.ti_user_id', '=', 'm_users.mu_id')
            ->leftJoin('t_files', 't_files.tf_user_id', '=', 'm_users.mu_id')
            ->where('tja_id', $id)
            ->first();

        if ($candidate) {
            $candidate->formatted_salary = number_format($candidate->tsd_salary, 0, ',', '.');
            $candidate->profile_image_url = $candidate->profile_image ? asset('images/profile/' . $candidate->profile_image) : asset('images/default-profile.png');
        }

        return $candidate;
    }

    public static function getAllCandidateReport($id, $progress)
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
            't_files.tf_url as file_url',
            'p_job.pc_descrip as job_type',
            'loc.pc_descrip as location',
            'cat.pc_descrip as category'
        )
            ->leftJoin('m_job', 'm_job.mj_id', '=', 't_job_apply.tja_job_id')
            ->leftJoin('m_users', 'm_users.mu_id', '=', 't_job_apply.tja_user_id')
            ->leftJoin('t_user_details', 't_user_details.tsd_user_id', '=', 'm_users.mu_id')
            ->leftJoin('p_common as edu', 'edu.pc_fieldcd', '=', 't_user_details.tsd_education')
            ->leftJoin('p_common as exp', 'exp.pc_fieldcd', '=', 't_user_details.tsd_experience')
            ->leftJoin('p_common as notice', 'notice.pc_fieldcd', '=', 't_user_details.tsd_join_notice')
            ->leftJoin('p_common as p_job', 'p_job.pc_fieldcd', '=', 'm_job.mj_type_job')
            ->leftJoin('p_common as loc', 'loc.pc_fieldcd', '=', 'm_job.mj_location')
            ->leftJoin('p_common as cat', 'cat.pc_fieldcd', '=', 'm_job.mj_category')
            ->leftJoin('t_images', 't_images.ti_user_id', '=', 'm_users.mu_id')
            ->leftJoin('t_files', 't_files.tf_user_id', '=', 'm_users.mu_id')
            ->whereNull('t_job_apply.tja_deleted_at')
            ->where('mj_id', $id)
            ->where('tja_progress', $progress)
            ->orderBy('t_job_apply.tja_id', 'asc')
            ->get()
            ->map(function ($item) {
                $item->formatted_salary = number_format($item->tsd_salary, 0, ',', '.');
                $item->profile_image_url = $item->profile_image ? asset('images/profile/' . $item->profile_image) : asset('images/default-profile.png');
                return $item;
            });
    }

    public static function getAllJobApplyUser($id)
    {
        return self::select(
            't_job_apply.*',
            'm_job.*',
            'p_job.pc_descrip as job_type',
            'loc.pc_descrip as location',
            'cat.pc_descrip as category',
            't_job_apply.created_at as tja_created_at'
        )
            ->leftJoin('m_job', 'm_job.mj_id', '=', 't_job_apply.tja_job_id')
            ->leftJoin('m_users', 'm_users.mu_id', '=', 't_job_apply.tja_user_id')
            ->leftJoin('p_common as p_job', 'p_job.pc_fieldcd', '=', 'm_job.mj_type_job')
            ->leftJoin('p_common as loc', 'loc.pc_fieldcd', '=', 'm_job.mj_location')
            ->leftJoin('p_common as cat', 'cat.pc_fieldcd', '=', 'm_job.mj_category')
            ->where('tja_user_id', $id)
            ->get();
    }
}
