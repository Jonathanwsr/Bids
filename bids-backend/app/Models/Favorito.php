<?php

class Favorito extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'video_id'];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}