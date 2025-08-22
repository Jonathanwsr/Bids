<?php

class VideoPrint extends Model
{
    use HasFactory;

    protected $fillable = ['arquivo', 'video_id', 'user_id'];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
