<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;
    // protected $guarded = [];

    protected $fillable = [
        'name',
        'username',
        'password',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
