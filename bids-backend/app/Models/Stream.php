<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stream extends Model
{
    protected $fillable = [
        'nome_sala',
        'user_id',
        'titulo',
        'started_at',
        'ended_at',
        'recording_url',
        'organizacao_id',
        'aprovada',
        'em_destaque'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function organizacao() {
        return $this->belongsTo(Organizacao::class);
    }
}

