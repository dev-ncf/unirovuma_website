<?php
// database/migrations/2026_01_01_000001_create_home_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Slides do Carrossel Principal
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('imagem')->nullable();
            $table->string('badge_texto')->nullable();
            $table->string('badge_icone')->nullable();
            $table->string('badge_cor')->default('orange'); // orange, yellow, blue
            $table->string('titulo');
            $table->string('subtitulo_destaque')->nullable();
            $table->text('descricao')->nullable();
            $table->string('destaque_texto')->nullable();
            $table->string('destaque_icone')->nullable();
            $table->string('estilo_gradiente')->default('horizontal'); // horizontal, vertical
            $table->json('botoes')->nullable(); // [{texto, url, cor, icone, target_blank, download}]
            $table->integer('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        // 2. Links Rápidos (Quick Links Grid)
        Schema::create('quick_links', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('subtitulo')->nullable();
            $table->string('icone')->default('link');
            $table->string('url');
            $table->string('tema_cor')->default('blue'); // blue, cyan
            $table->boolean('is_download')->default(false);
            $table->boolean('target_blank')->default(false);
            $table->integer('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        // 3. Identidade Institucional (Missão, Visão, Valores)
        Schema::create('institucional_identidades', function (Blueprint $table) {
            $table->id();
            $table->text('missao');
            $table->text('visao');
            $table->json('valores'); // [{nome: 'Excelência', destaque: false}, ...]
            $table->timestamps();
        });

        // 4. Estatísticas
        Schema::create('estatisticas', function (Blueprint $table) {
            $table->id();
            $table->string('valor'); // ex: 16k+, 785, 53
            $table->string('label');
            $table->string('cor')->default('white'); // orange, cyan, white
            $table->integer('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        // 5. Notícias
       Schema::table('unidade_noticias', function (Blueprint $table) {
            if (!Schema::hasColumn('unidade_noticias', 'imagens')) {
                $table->json('imagens')->nullable()->after('resumo');
            }
            if (!Schema::hasColumn('unidade_noticias', 'conteudo')) {
                $table->longText('conteudo')->nullable()->after('resumo');
            }
            if (!Schema::hasColumn('unidade_noticias', 'categoria')) {
                $table->string('categoria')->nullable()->after('titulo');
            }
            if (!Schema::hasColumn('unidade_noticias', 'autor')) {
                $table->string('autor')->nullable()->after('conteudo');
            }
            if (!Schema::hasColumn('unidade_noticias', 'visualizacoes')) {
                $table->unsignedInteger('visualizacoes')->default(0);
            }
            if (!Schema::hasColumn('unidade_noticias', 'destaque')) {
                $table->boolean('destaque')->default(false);
            }
            if (!Schema::hasColumn('unidade_noticias', 'ativo')) {
                $table->boolean('ativo')->default(true);
            }
        });
 

        // 6. Categorias de Eventos e Eventos
        Schema::create('evento_categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('slug')->unique();
            $table->integer('ordem')->default(0);
            $table->timestamps();
        });

        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('evento_categorias')->cascadeOnDelete();
            $table->string('titulo');
            $table->string('imagem');
            $table->string('url')->nullable();
            $table->date('data_evento')->nullable();
            $table->integer('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        // 7. Parceiros
        Schema::create('parceiros', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('logo');
            $table->string('url')->nullable();
            $table->integer('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parceiros');
        Schema::dropIfExists('eventos');
        Schema::dropIfExists('evento_categorias');
        Schema::table('unidade_noticias', function (Blueprint $table) {
            $cols = ['imagens', 'conteudo', 'categoria', 'autor', 'visualizacoes', 'destaque', 'ativo'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('unidade_noticias', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
        Schema::dropIfExists('estatisticas');
        Schema::dropIfExists('institucional_identidades');
        Schema::dropIfExists('quick_links');
        Schema::dropIfExists('slides');
    }
};