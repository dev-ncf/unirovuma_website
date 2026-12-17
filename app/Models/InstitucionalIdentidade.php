<?php

// app/Models/InstitucionalIdentidade.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitucionalIdentidade extends Model
{
    protected $fillable = [
        'missao',
        'visao',
        'valores',
    ];

    protected $casts = [
        'valores' => 'array',
    ];
}