<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // علاقة المستخدم مع البوستات
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // التحقق إذا كان المستخدم أدمن
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // التحقق إذا كان المستخدم عادي
    public function isUser()
    {
        return $this->role === 'user';
    }
}