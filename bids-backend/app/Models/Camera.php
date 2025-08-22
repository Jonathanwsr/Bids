<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camera extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'ip_stream',
        'localizacao',
        'user_id',
        'usuario',
        'senha',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
