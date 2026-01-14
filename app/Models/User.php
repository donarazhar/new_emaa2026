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
    public $incrementing = true;

    protected $fillable = [
        'nama_user',
        'email',
        'nohp',
        'password',
        'level',
        'foto_user',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'level' => 'integer',
    ];

    /**
     * Get the password for the user (untuk authentication)
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->level === 1;
    }

    /**
     * Check if user is regular user
     */
    public function isUser(): bool
    {
        return $this->level === 3;
    }
}