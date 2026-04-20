<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorialDetail extends Model
{
    protected $fillable = [
        'tutorial_id',
        'text',
        'gambar',
        'code',
        'url',
        'order',
        'status',
    ];

    /**
     * Relasi balik: detail milik satu tutorial
     */
    public function tutorial()
    {
        return $this->belongsTo(Tutorial::class);
    }
}