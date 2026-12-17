<?php

// app/Models/Slide.php
namespace App\Models;

use App\Models\Concerns\ResolvesAssetPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use ResolvesAssetPath;

    protected $fillable = [
        'imagem',
        'badge_texto',
        'badge_icone',
        'badge_cor',
        'titulo',
        'subtitulo_destaque',
        'descricao',
        'destaque_texto',
        'destaque_icone',
        'estilo_gradiente',
        'botoes',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'botoes' => 'array',
        'ativo' => 'boolean',
    ];

    public function getImagemUrlAttribute(): ?string
    {
        return $this->resolveFileUrl($this->imagem);
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true)->orderBy('ordem');
    }
}