<?php

// app/Models/Parceiro.php
namespace App\Models;

use App\Models\Concerns\ResolvesAssetPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Parceiro extends Model
{
    use ResolvesAssetPath;

    protected $fillable = [
        'nome',
        'logo',
        'url',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveFileUrl($this->logo);
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true)->orderBy('ordem');
    }
}