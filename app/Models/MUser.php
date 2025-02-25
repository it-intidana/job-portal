<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class MUser extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'm_users';
    protected $primaryKey = 'mu_id';
    public $timestamps = true;

    protected $fillable = [
        'mu_name',
        'mu_email',
        'mu_mobile',
        'mu_password',
        'mu_role',
        'mu_verify',
        'mu_last_login',
    ];

    protected $hidden = [
        'mu_password',
        'remember_token',
    ];

    protected $casts = [
        'mu_last_login' => 'datetime',
    ];
}
