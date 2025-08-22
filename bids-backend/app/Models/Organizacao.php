<?php

class Organizacao extends Model
{
    protected $table = 'organizacoes';

    protected $fillable = [
        'nome',
        'id_organizador',
        'associados_id',
        'colaboradores_id',
        'lugar',
        'foto',
        'descricao',
        'lives',
        'lances',
        'favoritos',
        'status',
    ];

    protected $casts = [
        'associados_id' => 'array',
        'colaboradores_id' => 'array',
        'lives' => 'array',
        'lances' => 'array',
        'favoritos' => 'array',
        'midias' => 'array',
    ];

    public function organizador()
    {
        return $this->belongsTo(User::class, 'id_organizador');
    }

    public function membros()
    {
        return $this->belongsToMany(User::class, 'organizacao_user')->withTimestamps();
    }
}
