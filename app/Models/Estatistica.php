<?php

// app/Models/Estatistica.php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Estatistica extends Model
{
    protected $fillable = [
        'valor',
        'label',
        'cor',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function scopeAtivas(Builder $query): Builder
    {
        return $query->where('ativo', true)->orderBy('ordem');
    }
}