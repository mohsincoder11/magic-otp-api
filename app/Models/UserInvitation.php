<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class UserInvitation extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'token',
        'status',
        'token_expires_at'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
    public function user()
    {
        return $this->hasOne(User::class, 'email', 'email');
    }
}
