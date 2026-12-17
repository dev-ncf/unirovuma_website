<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class UnidadeNoticia extends Model
{
    protected $guarded = [];

    protected $casts = [
        'imagens' => 'array',
        'data' => 'date',
        'destaque' => 'boolean',
        'ativo' => 'boolean',
    ];

    // Especificar 'unidade_academica_id' para o relacionamento funcionar corretamente!
    public function unidade(): BelongsTo
    {
        return $this->belongsTo(UnidadeAcademica::class, 'unidade_academica_id');
    }

    public function getGaleriaUrlsAttribute(): array
    {
        $imagens = is_array($this->imagens) ? $this->imagens : [];

        return collect($imagens)->map(function ($path) {
            if (Str::startsWith($path, ['http://', 'https://', '/'])) {
                return $path;
            }
            return file_exists(public_path($path))
                ? asset($path)
                : asset('storage/' . $path);
        })->values()->all();
    }

    public function getImagemCapaAttribute(): string
    {
        return $this->galeria_urls[0] ?? asset('images/sem-imagem.jpg');
    }
}