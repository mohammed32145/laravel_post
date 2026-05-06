<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'image',
        'status',
    ];

    // علاقة البوست مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // التحقق إذا كان المستخدم يملك هذا البوست
    public function isOwnedBy(User $user)
    {
        return $this->user_id === $user->id;
    }
}