<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoogleUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'google_id',
        'given_name',
        'family_name',
        'picture',
        'email_verified',
        'token',
        'expires_in',
        'scopes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
