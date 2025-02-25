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
}
