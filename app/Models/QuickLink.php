<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetPath;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class QuickLink extends Model
{
    use ResolvesAssetPath;

    protected $guarded = [];

    protected $casts = [
        'is_download' => 'boolean',
        'target_blank' => 'boolean',
        'ativo' => 'boolean',
    ];

    public function getResolvedUrlAttribute(): string
    {
        $arquivo = $this->arquivo;

        // Caso venha em array ou JSON string
        if (is_string($arquivo) && str_starts_with($arquivo, '[')) {
            $arquivo = json_decode($arquivo, true)[0] ?? null;
        } elseif (is_array($arquivo)) {
            $arquivo = $arquivo[0] ?? null;
        }

        if (!empty($arquivo) && ($this->tipo_destino === 'arquivo' || empty($this->url))) {
            return $this->resolveFileUrl($arquivo) ?? '#';
        }

        if (!empty($this->url)) {
            return $this->resolveFileUrl($this->url) ?? '#';
        }

        return '#';
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('ativo', true)->orderBy('ordem');
    }
}