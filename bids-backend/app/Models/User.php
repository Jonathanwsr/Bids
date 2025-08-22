<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; 

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name', 'email', 'password', 'role', 'id_assas', 'foto',
        'status', 'organizacao_id', 'tipo'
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
        'password' => 'hashed',
    ];



    public function isOrganizador(): bool {
    return $this->role === 'organizador';
}

public function organizacao() {
    return $this->belongsTo(Organizacao::class, 'organizacao_id');
}

public function streamsOrganizacao() {
    return Stream::where('organizacao_id', $this->organizacao_id)->get();
}

public function organizacoes()
{
    return $this->belongsToMany(Organizacao::class)->withTimestamps();
}



}
