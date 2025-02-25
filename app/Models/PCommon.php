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

    public static function jobLocation()
    {
        return PCommon::where('pc_fieldnm', 'JOBLOCATION')->get();
    }

    public static function jobType()
    {
        return PCommon::where('pc_fieldnm', 'JOBTYPE')->get();
    }

    public static function jobExperience()
    {
        return PCommon::where('pc_fieldnm', 'EXPERIENCE')->get();
    }

    public static function jobCategory()
    {
        return PCommon::where('pc_fieldnm', 'CATEGORYJOB')->get();
    }
}
