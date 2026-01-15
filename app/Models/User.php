<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tbl_user';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_user',
        'email',
        'nohp',
        'password',
        'level',
        'foto_user',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'level' => 'integer',
    ];

    /**
     * Relasi ke tabel marbout
     * Satu user bisa jadi satu marbot (One to One)
     */
    public function marbout()
    {
        return $this->hasOne(Marbout::class, 'id_user', 'id_user');
    }

    /**
     * Get the password for the user.
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->level == 1;
    }

    /**
     * Check if user is regular user
     */
    public function isUser()
    {
        return $this->level == 2;
    }

    /**
     * Accessor untuk foto URL
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto_user && file_exists(public_path('uploads/users/' . $this->foto_user))) {
            return asset('uploads/users/' . $this->foto_user);
        }
        return asset('images/default-avatar.png');
    }
}
