<?php

use App\Models\UnidadeAcademica;
use App\Models\UnidadeNoticia;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    #[Url(except: '')]
    public string $busca = '';

    #[Url(except: '')]
    public string $unidadeId = '';

    #[Url(except: '')]
    public string $categoria = '';

    #[Url(except: 'recentes')]
    public string $ordem = 'recentes';

    // Reseta para a página 1 sempre que qualquer filtro mudar
    public function updatedBusca(): void { $this->resetPage(); }
    public function updatedUnidadeId(): void { $this->resetPage(); }
    public function updatedCategoria(): void { $this->resetPage(); }
    public function updatedOrdem(): void { $this->resetPage(); }

    public function limparFiltros(): void
    {
        $this->reset(['busca', 'unidadeId', 'categoria', 'ordem']);
        $this->resetPage();
    }

    #[Computed]
    public function unidades()
    {
        return UnidadeAcademica::orderBy('nome')->get();
    }

    #[Computed]
    public function categorias(): array
    {
        if (!Schema::hasColumn('unidade_noticias', 'categoria')) {
            return [];
        }

        return UnidadeNoticia::query()
            ->when(Schema::hasColumn('unidade_noticias', 'ativo'), fn ($q) => $q->where('ativo', true))
            ->whereNotNull('categoria')
            ->where('categoria', '!=', '')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria')
            ->all();
    }

    #[Computed]
    public function noticias()
    {
        $temAtivo = Schema::hasColumn('unidade_noticias', 'ativo');
        $temCategoria = Schema::hasColumn('unidade_noticias', 'categoria');
        $temAutor = Schema::hasColumn('unidade_noticias', 'autor');
        $temVistas = Schema::hasColumn('unidade_noticias', 'visualizacoes');

        $query = UnidadeNoticia::with('unidade')
            ->when($temAtivo, fn ($q) => $q->where('ativo', true))
            ->when($this->busca !== '', function ($q) use ($temCategoria, $temAutor) {
                $termo = '%' . $this->busca . '%';
                $q->where(function ($sub) use ($termo, $temCategoria, $temAutor) {
                    $sub->where('titulo', 'like', $termo)
                        ->orWhere('resumo', 'like', $termo);
                    if ($temCategoria) {
                        $sub->orWhere('categoria', 'like', $termo);
                    }
                    if ($temAutor) {
                        $sub->orWhere('autor', 'like', $termo);
                    }
                });
            })
            ->when($this->unidadeId !== '', fn ($q) => $q->where('unidade_academica_id', $this->unidadeId))
            ->when($temCategoria && $this->categoria !== '', fn ($q) => $q->where('categoria', $this->categoria));

        match ($this->ordem) {
            'antigas' => $query->orderBy('data')->orderBy('id'),
            'vistas' => $temVistas
                ? $query->orderByDesc('visualizacoes')->orderByDesc('data')
                : $query->orderByDesc('data'),
            default => $query->orderByDesc('data')->orderByDesc('id'),
        };

        return $query->paginate(9);
    }
};
?>

<div class="bg-slate-50 min-h-screen">
    <!-- CABEÇALHO -->
    <section class="bg-[#00225a] text-white py-16 relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <nav class="text-xs font-bold uppercase tracking-widest text-blue-200 mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-orange-400 transition">Início</a>
                <span>/</span>
                <span class="text-orange-400">Notícias</span>
            </nav>
            <h1 class="text-3xl md:text-5xl font-black uppercase italic">
                Todas as <span class="text-orange-400 not-italic">Notícias</span>
            </h1>
            <p class="text-sm md:text-base text-blue-100 mt-3 max-w-2xl font-light">
                Acompanhe as novidades, eventos académicos, comunicados e publicações de todas as unidades da UniRovuma.
            </p>
        </div>
    </section>

    <!-- BARRA DE FILTROS -->
    <section class="container mx-auto px-6 -mt-8 relative z-20">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <!-- Pesquisa -->
                <div class="md:col-span-5">
                    <label class="block text-[10px] font-black uppercase text-slate-500 mb-1.5 tracking-wider">
                        Pesquisar
                    </label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text"
                            wire:model.live.debounce.300ms="busca"
                            placeholder="Buscar por título, resumo, autor..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-blue-900 focus:ring-blue-900">
                    </div>
                </div>

                <!-- Unidade Académica -->
                <div class="md:col-span-3">
                    <label class="block text-[10px] font-black uppercase text-slate-500 mb-1.5 tracking-wider">
                        Unidade Académica
                    </label>
                    <select wire:model.live="unidadeId"
                        class="w-full py-2.5 px-3 rounded-xl border border-slate-200 text-sm focus:border-blue-900 focus:ring-blue-900">
                        <option value="">Todas as Unidades</option>
                        @foreach ($this->unidades as $unidade)
                            <option value="{{ $unidade->id }}">{{ $unidade->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Categoria -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black uppercase text-slate-500 mb-1.5 tracking-wider">
                        Categoria
                    </label>
                    <select wire:model.live="categoria"
                        class="w-full py-2.5 px-3 rounded-xl border border-slate-200 text-sm focus:border-blue-900 focus:ring-blue-900">
                        <option value="">Todas</option>
                        @foreach ($this->categorias as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Ordenação -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black uppercase text-slate-500 mb-1.5 tracking-wider">
                        Ordenar por
                    </label>
                    <select wire:model.live="ordem"
                        class="w-full py-2.5 px-3 rounded-xl border border-slate-200 text-sm focus:border-blue-900 focus:ring-blue-900">
                        <option value="recentes">Mais recentes</option>
                        <option value="antigas">Mais antigas</option>
                        <option value="vistas">Mais lidas</option>
                    </select>
                </div>
            </div>

            @if ($busca !== '' || $unidadeId !== '' || $categoria !== '' || $ordem !== 'recentes')
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium">
                        Mostrando <strong class="text-blue-900">{{ $this->noticias->total() }}</strong> resultado(s)
                    </span>
                    <button type="button" wire:click="limparFiltros"
                        class="text-orange-600 hover:text-blue-900 font-bold uppercase flex items-center gap-1 transition">
                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> Limpar filtros
                    </button>
                </div>
            @endif
        </div>
    </section>

    <!-- GRID DE NOTÍCIAS -->
    <section class="container mx-auto px-6 py-14">
        <div wire:loading.class="opacity-50" class="transition-opacity duration-200">
            @if ($this->noticias->isNotEmpty())
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($this->noticias as $noticia)
                        <a href="{{ route('noticias.show', $noticia) }}" wire:key="noticia-{{ $noticia->id }}" class="group block">
                            <article class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500 h-full flex flex-col">
                                <div class="relative h-56 overflow-hidden bg-slate-200">
                                    <img src="{{ $noticia->imagem_capa }}" alt="{{ $noticia->titulo }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                                    <span class="absolute top-4 left-4 bg-blue-900 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider shadow">
                                        {{ $noticia->categoria ?? $noticia->unidade?->sigla ?? $noticia->unidade?->nome ?? 'Notícias' }}
                                    </span>

                                    @if (count($noticia->galeria_urls) > 1)
                                        <span class="absolute bottom-3 right-3 bg-black/70 text-white text-[10px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1">
                                            <i data-lucide="images" class="w-3 h-3"></i> {{ count($noticia->galeria_urls) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="p-6 flex-1 flex flex-col justify-between">
                                    <div>
                                        @if ($noticia->unidade)
                                            <span class="text-[10px] font-bold uppercase text-orange-600 tracking-wider">
                                                {{ $noticia->unidade->nome }}
                                            </span>
                                        @endif

                                        <h2 class="text-lg font-bold text-blue-900 leading-snug group-hover:text-orange-500 transition-colors mt-1 italic">
                                            {{ $noticia->titulo }}
                                        </h2>

                                        @if ($noticia->resumo)
                                            <p class="text-xs text-slate-500 mt-2.5 line-clamp-3 leading-relaxed">
                                                {{ $noticia->resumo }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="mt-6 flex flex-wrap items-center gap-4 text-[10px] text-slate-500 border-t pt-4 font-bold uppercase tracking-tighter">
                                        <span class="flex items-center gap-1.5">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-orange-500"></i>
                                            {{ optional($noticia->data)->translatedFormat('d F Y') }}
                                        </span>

                                        @if (!empty($noticia->autor))
                                            <span class="flex items-center gap-1.5">
                                                <i data-lucide="user" class="w-3.5 h-3.5 text-orange-500"></i>
                                                {{ $noticia->autor }}
                                            </span>
                                        @endif

                                        @if (($noticia->visualizacoes ?? 0) > 0)
                                            <span class="flex items-center gap-1.5 ml-auto">
                                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                                {{ $noticia->visualizacoes }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </a>
                    @endforeach
                </div>

                <!-- PAGINAÇÃO -->
                <div class="mt-12">
                    {{ $this->noticias->links() }}
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-100 p-16 text-center">
                    <i data-lucide="newspaper" class="w-12 h-12 text-slate-300 mx-auto mb-4"></i>
                    <h3 class="text-lg font-bold text-blue-900">Nenhuma notícia encontrada</h3>
                    <p class="text-sm text-slate-500 mt-1">Tente ajustar os termos da pesquisa ou limpar os filtros.</p>
                </div>
            @endif
        </div>
    </section>
</div>

<script>
    const refreshNewsIcons = () => {
        if (window.lucide) lucide.createIcons();
    };

    refreshNewsIcons();
    document.addEventListener('livewire:navigated', refreshNewsIcons);
    Livewire.hook('morph.updated', refreshNewsIcons);
</script>