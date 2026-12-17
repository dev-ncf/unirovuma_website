<?php

// app/Models/EventoCategoria.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class EventoCategoria extends Model
{
    protected $fillable = [
        'nome',
        'slug',
        'ordem',
    ];

    protected static function booted(): void
    {
        // Gera o slug automaticamente caso não seja informado no Filament
        static::saving(function (EventoCategoria $categoria) {
            if (empty($categoria->slug)) {
                $categoria->slug = Str::slug($categoria->nome);
            }
        });
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(Evento::class, 'categoria_id');
    }
}