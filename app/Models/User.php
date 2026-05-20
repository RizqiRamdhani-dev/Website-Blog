<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'name',
        'bio',
        'email',
        'profile_image',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi user -> articles
    public function articles()
    {
        return $this->hasMany(Article::class, 'user_id', 'id_user');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'id_user');
    }

    public function likes()
    {
        return $this->hasMany(Like::class, 'user_id', 'id_user');
    }
}
