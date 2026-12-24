<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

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

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'prof_classe', 'user_id', 'classe_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function cahierTextes()
    {
        return $this->hasMany(CahierTexte::class);
    }
    
    public function professors()
{
    return $this->belongsToMany(User::class, 'prof_classe', 'classe_id', 'user_id');
}

}
