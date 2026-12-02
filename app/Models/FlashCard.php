<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashCard extends Model
{
    protected $table = 'flash_cards';

    protected $fillable = ['front', 'back', 'deck', 'knew'];

    protected $casts = ['knew' => 'boolean'];
}
