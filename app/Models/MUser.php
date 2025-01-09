<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class MUser extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'm_users'; // Nama tabel
    protected $primaryKey = 'mu_id'; // Primary key
    public $timestamps = true; // Mendukung created_at dan updated_at

    protected $fillable = [
        'mu_name',
        'mu_email',
        'mu_mobile',
        'mu_password',
        'mu_role',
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
