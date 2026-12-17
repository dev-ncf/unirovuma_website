<?php

// app/Models/Evento.php
namespace App\Models;

use App\Models\Concerns\ResolvesAssetPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evento extends Model
{
    use ResolvesAssetPath;

    protected $fillable = [
        'categoria_id',
        'titulo',
        'imagem',
        'url',
        'data_evento',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'data_evento' => 'date',
        'ativo' => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(EventoCategoria::class, 'categoria_id');
    }

    public function getImagemUrlAttribute(): ?string
    {
        return $this->resolveFileUrl($this->imagem);
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true)->orderBy('ordem');
    }
}