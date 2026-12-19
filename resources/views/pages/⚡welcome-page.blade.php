<?php

use App\Models\Direcao;
use App\Models\Estatistica;
use App\Models\Evento;
use App\Models\EventoCategoria;
use App\Models\InstitucionalIdentidade;
use App\Models\Parceiro;
use App\Models\QuickLink;
use App\Models\Slide;
use App\Models\UnidadeNoticia;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public string $eventoFilter = 'all';

    public function setEventFilter(string $slug): void
    {
        $this->eventoFilter = $slug;
    }

    #[Computed]
    public function slides()
    {
        return Slide::ativos()->get();
    }

    #[Computed]
    public function quickLinks()
    {
        return QuickLink::ativos()->get();
    }

    #[Computed]
    public function identidade()
    {
        return InstitucionalIdentidade::first();
    }

    #[Computed]
    public function estatisticas()
    {
        return Estatistica::ativas()->get();
    }

    #[Computed]
    public function ultimasNoticias()
    {
        return UnidadeNoticia::with('unidade')->when(Schema::hasColumn('unidade_noticias', 'ativo'), fn($q) => $q->where('ativo', true))->orderByDesc('data')->orderByDesc('id')->take(2)->get();
    }

    #[Computed]
    public function noticiasDinamicas()
    {
        return UnidadeNoticia::with('unidade')->when(Schema::hasColumn('unidade_noticias', 'ativo'), fn($q) => $q->where('ativo', true))->when(Schema::hasColumn('unidade_noticias', 'destaque'), fn($q) => $q->where('destaque', true))->orderByDesc('data')->orderByDesc('id')->take(4)->get();
    }

    #[Computed]
    public function direcao()
    {
        return Direcao::take(3)->get();
    }

    #[Computed]
    public function eventoCategorias()
    {
        return EventoCategoria::orderBy('ordem')->get();
    }

    #[Computed]
    public function eventos()
    {
        return Evento::with('categoria')
            ->ativos()
            ->when($this->eventoFilter !== 'all', function ($q) {
                $q->whereHas('categoria', fn($c) => $c->where('slug', $this->eventoFilter));
            })
            ->get();
    }

    #[Computed]
    public function parceiros()
    {
        return Parceiro::ativos()->get();
    }
};
?>

<div>
    <!-- 1. CAROUSEL PRINCIPAL (Swiper) -->
    @if ($this->slides->isNotEmpty())
        <section class="relative group" wire:ignore>
            <div class="swiper mySwiper h-[550px] md:h-[700px] w-full">
                <div class="swiper-wrapper text-white">
                    @foreach ($this->slides as $slide)
                        @php
                            $gradiente = match ($slide->estilo_gradiente) {
                                'vertical_erasmus' => 'bg-gradient-to-t from-[#003366] via-[#003366]/60 to-transparent',
                                'vertical' => 'bg-gradient-to-t from-[#00225a] via-[#00225a]/60 to-transparent',
                                default => 'bg-gradient-to-r from-[#00225a] via-[#00225a]/60 to-transparent',
                            };

                            $badgeClass = match ($slide->badge_cor) {
                                'yellow' => 'bg-yellow-500 text-blue-900',
                                'blue' => 'bg-blue-600 text-white',
                                default => 'bg-orange-600 text-white',
                            };
                        @endphp

                        <div class="swiper-slide bg-slate-900 relative overflow-hidden">
                            @if ($slide->imagem_url)
                                <img src="{{ $slide->imagem_url }}" alt="{{ $slide->titulo }}"
                                    class="absolute inset-0 w-full h-full object-cover opacity-60 transition-transform duration-[10s] scale-110 group-hover:scale-100">
                            @endif

                            <div class="absolute inset-0 {{ $gradiente }}"></div>

                            <div
                                class="relative z-10 h-full container mx-auto px-6 flex flex-col justify-center items-start space-y-6">
                                @if ($slide->badge_texto)
                                    <span
                                        class="{{ $badgeClass }} px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-[0.2em] shadow-lg flex items-center gap-2">
                                        @if ($slide->badge_icone)
                                            <i data-lucide="{{ $slide->badge_icone }}" class="w-4 h-4"></i>
                                        @endif
                                        {{ $slide->badge_texto }}
                                    </span>
                                @endif

                                <h2 class="text-4xl md:text-7xl font-black leading-none max-w-4xl uppercase italic">
                                    {{ $slide->titulo }}
                                    @if ($slide->subtitulo_destaque)
                                        <br>
                                        <span
                                            class="{{ $slide->badge_cor === 'yellow' ? 'text-yellow-400' : 'text-orange-400' }} not-italic">
                                            {{ $slide->subtitulo_destaque }}
                                        </span>
                                    @endif
                                </h2>

                                @if ($slide->descricao || $slide->destaque_texto)
                                    <p class="text-sm md:text-xl opacity-90 max-w-2xl font-light leading-relaxed">
                                        {{ $slide->descricao }}
                                        @if ($slide->destaque_texto)
                                            <strong
                                                class="block mt-2 {{ $slide->badge_cor === 'yellow' ? 'text-yellow-400 border-l-2 border-yellow-400 pl-3 italic' : 'text-white' }}">
                                                @if ($slide->destaque_icone)
                                                    <i data-lucide="{{ $slide->destaque_icone }}"
                                                        class="inline w-5 h-5 mr-1 text-orange-400"></i>
                                                @endif
                                                {{ $slide->destaque_texto }}
                                            </strong>
                                        @endif
                                    </p>
                                @endif

                                @if (!empty($slide->botoes))
                                    <div class="flex flex-wrap gap-4 pt-2">
                                        @foreach ($slide->botoes as $btn)
                                            @php
                                                $btnClass = match ($btn['cor'] ?? 'orange') {
                                                    'green' => 'bg-green-500 hover:bg-green-600 text-white',
                                                    'blue' => 'bg-blue-600 hover:bg-blue-700 text-white',
                                                    'yellow' => 'bg-yellow-500 hover:bg-yellow-400 text-blue-900',
                                                    default => 'bg-orange-500 hover:bg-orange-600 text-white',
                                                };

                                                $tipoDestino = $btn['tipo_destino'] ?? 'url';
                                                $arquivo = is_array($btn['arquivo'] ?? null)
                                                    ? $btn['arquivo'][0] ?? null
                                                    : $btn['arquivo'] ?? null;

                                                if ($tipoDestino === 'arquivo' && $arquivo) {
                                                    $btnUrl = asset('storage/' . $arquivo);
                                                } else {
                                                    $rawUrl = $btn['url'] ?? '#';
                                                    $btnUrl = \Illuminate\Support\Str::startsWith($rawUrl, [
                                                        'http://',
                                                        'https://',
                                                        '/',
                                                        '#',
                                                    ])
                                                        ? $rawUrl
                                                        : (file_exists(public_path($rawUrl))
                                                            ? asset($rawUrl)
                                                            : asset('storage/' . $rawUrl));
                                                }
                                            @endphp

                                            <a href="{{ $btnUrl }}"
                                                @if (!empty($btn['target_blank'])) target="_blank" rel="noopener noreferrer" @endif
                                                @if (!empty($btn['download'])) download @endif
                                                class="{{ $btnClass }} px-8 py-4 rounded-xl font-black uppercase text-sm transition-all shadow-2xl flex items-center gap-2">
                                                {{ $btn['texto'] ?? 'Saiba mais' }}
                                                @if (!empty($btn['icone']))
                                                    <i data-lucide="{{ $btn['icone'] }}" class="w-4 h-4"></i>
                                                @endif
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div
                    class="swiper-button-next !text-white !w-12 !h-12 after:!text-xl hidden md:flex hover:bg-white/10 rounded-full transition">
                </div>
                <div
                    class="swiper-button-prev !text-white !w-12 !h-12 after:!text-xl hidden md:flex hover:bg-white/10 rounded-full transition">
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>
    @endif

    <!-- 2. QUICK LINKS GRID -->
    <!-- 2. QUICK LINKS GRID -->
    @if ($this->quickLinks->isNotEmpty())
        <section class="relative z-30 container mx-auto px-6 -mt-10 md:-mt-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($this->quickLinks as $link)
                    @php $isCyan = $link->tema_cor === 'cyan'; @endphp

                    <a href="{{ $link->resolved_url }}" @if ($link->is_download) download @endif
                        @if ($link->target_blank) target="_blank" rel="noopener noreferrer" @endif
                        class="bg-white p-6 rounded-2xl shadow-xl flex flex-col items-center text-center border-b-4 {{ $isCyan ? 'border-cyan-500' : 'border-blue-900' }} hover:-translate-y-2 transition duration-300">

                        <div
                            class="w-12 h-12 {{ $isCyan ? 'bg-cyan-50 text-cyan-700' : 'bg-blue-50 text-blue-900' }} rounded-full flex items-center justify-center mb-3">
                            <i data-lucide="{{ $link->icone }}"></i>
                        </div>

                        <span class="text-xs font-black uppercase {{ $isCyan ? 'text-cyan-800' : 'text-blue-900' }}">
                            {{ $link->titulo }}
                        </span>

                        @if ($link->subtitulo)
                            <span class="text-[10px] text-slate-500 mt-1 uppercase tracking-tighter">
                                {{ $link->subtitulo }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- 3. IDENTIDADE (Missão/Visão/Valores) -->
    @if ($this->identidade)
        <section class="py-24 container mx-auto px-6">
            <div class="grid lg:grid-cols-3 gap-8">
                <div
                    class="bg-white p-8 rounded-3xl border border-slate-100 hover:border-blue-500 transition-all group relative overflow-hidden">
                    <i data-lucide="target"
                        class="absolute -top-4 -right-4 w-24 h-24 opacity-5 text-slate-900 group-hover:scale-110 transition"></i>
                    <h3 class="text-2xl font-black text-blue-900 mb-4 italic uppercase">Missão</h3>
                    <p
                        class="text-slate-600 leading-relaxed text-sm text-justify font-medium uppercase tracking-tight italic">
                        {{ $this->identidade->missao }}
                    </p>
                </div>

                <div class="bg-blue-900 p-8 rounded-3xl text-white shadow-2xl relative overflow-hidden">
                    <h3 class="text-2xl font-black text-orange-400 mb-4 italic uppercase">Visão</h3>
                    <p class="text-blue-100 leading-relaxed text-sm text-justify italic font-medium">
                        {{ $this->identidade->visao }}
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-slate-100 italic">
                    <h3 class="text-2xl font-black text-blue-900 mb-4 uppercase italic">Valores</h3>
                    <div class="flex flex-wrap gap-2 uppercase text-[10px] font-bold italic">
                        @foreach ($this->identidade->valores ?? [] as $valor)
                            <span
                                class="bg-slate-100 px-3 py-1 rounded-full {{ !empty($valor['destaque']) ? 'border border-orange-200 text-orange-600' : '' }}">
                                {{ $valor['nome'] ?? '' }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- 4. ESTATÍSTICAS -->
    @if ($this->estatisticas->isNotEmpty())
        <section class="py-20 bg-[#00225a] text-white">
            <div class="container mx-auto px-6 grid md:grid-cols-3 gap-12 text-center">
                @foreach ($this->estatisticas as $stat)
                    @php
                        $statColor = match ($stat->cor) {
                            'orange' => 'text-orange-400',
                            'cyan' => 'text-cyan-400',
                            default => 'text-white',
                        };
                    @endphp
                    <div>
                        <div class="text-6xl font-black {{ $statColor }} mb-2 italic">{{ $stat->valor }}</div>
                        <div class="text-xs font-bold uppercase tracking-[0.2em] text-blue-200">{{ $stat->label }}
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- 5. ÚLTIMAS NOTÍCIAS E REITORIA -->
    <section class="py-24 container mx-auto px-6 grid lg:grid-cols-3 gap-16">
        <div class="lg:col-span-2">
            <h2
                class="text-2xl font-black text-blue-900 mb-10 uppercase italic border-l-4 border-orange-500 pl-4 tracking-tight">
                Últimas Notícias
            </h2>
            <div class="grid md:grid-cols-2 gap-8">
                @forelse ($this->ultimasNoticias as $noticia)
                    <a href="{{ route('noticias.show', $noticia) }}" class="group block">
                        <article>
                            <div class="relative overflow-hidden rounded-2xl aspect-video mb-4">
                                <img src="{{ $noticia->imagem_capa }}" alt="{{ $noticia->titulo }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <span
                                    class="absolute top-4 left-4 bg-blue-600 text-white text-[10px] font-bold px-2 py-1 rounded uppercase">
                                    {{ $noticia->categoria ?? ($noticia->unidade?->sigla ?? ($noticia->unidade?->nome ?? 'Notícias')) }}
                                </span>
                                @if (count($noticia->galeria_urls) > 1)
                                    <span
                                        class="absolute bottom-3 right-3 bg-black/70 text-white text-[10px] font-bold px-2 py-1 rounded-md flex items-center gap-1">
                                        <i data-lucide="images" class="w-3 h-3"></i>
                                        {{ count($noticia->galeria_urls) }} fotos
                                    </span>
                                @endif
                            </div>
                            <h3 class="font-bold text-blue-900 leading-tight group-hover:text-orange-500 transition">
                                {{ $noticia->titulo }}
                            </h3>
                            @if ($noticia->resumo)
                                <p class="text-xs text-slate-600 mt-2 line-clamp-2">{{ $noticia->resumo }}</p>
                            @endif
                            <p class="text-xs text-slate-500 mt-2 flex items-center gap-1">
                                <i data-lucide="calendar" class="w-3 h-3"></i>
                                {{ optional($noticia->data)->translatedFormat('d F Y') }}
                            </p>
                        </article>
                    </a>
                @empty
                    <p class="text-sm text-slate-500 italic">Nenhuma notícia publicada no momento.</p>
                @endforelse
            </div>
        </div>

        <!-- Gabinete da Reitoria -->
        <div class="space-y-10">
            <h2 class="text-2xl font-black text-blue-900 mb-10 uppercase italic text-center">Gabinete da Reitoria</h2>

            @php
                $reitor = $this->direcao->first(
                    fn($item) => str_contains(strtolower($item->cargo), 'reitor') &&
                        !str_contains(strtolower($item->cargo), 'vice'),
                );
                $vices = $this->direcao->reject(fn($item) => $reitor && $item->id === $reitor->id);
            @endphp

            @if ($reitor)
                <div class="flex flex-col items-center text-center">
                    <div class="w-44 h-44 rounded-full border-4 border-blue-900 overflow-hidden mb-4 shadow-xl">
                        <img src="{{ $reitor->foto_url ?? asset('storage/' . $reitor->foto) }}"
                            alt="{{ $reitor->nome_completo }}" class="w-full h-full object-cover">
                    </div>
                    <h4 class="text-sm font-black uppercase text-blue-900 leading-tight">{{ $reitor->nome_completo }}
                    </h4>
                    <span
                        class="text-[11px] font-bold text-orange-600 uppercase tracking-widest mt-1">{{ $reitor->cargo }}</span>
                </div>
            @endif

            @if ($vices->isNotEmpty())
                <div class="flex flex-row justify-center items-start gap-8 md:gap-16 pt-2">
                    @foreach ($vices as $item)
                        <div class="flex flex-col items-center text-center max-w-[200px]">
                            <div
                                class="w-36 h-36 rounded-full border-4 border-yellow-900 overflow-hidden mb-4 shadow-xl">
                                <img src="{{ $item->foto_url ?? asset('storage/' . $item->foto) }}"
                                    alt="{{ $item->nome_completo }}" class="w-full h-full object-cover">
                            </div>
                            <h4 class="text-xs font-black uppercase text-blue-900 leading-tight">
                                {{ $item->nome_completo }}</h4>
                            <span
                                class="text-[10px] font-bold text-orange-600 uppercase tracking-widest mt-1">{{ $item->cargo }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 6. NOTÍCIAS DINÂMICAS E PRÓXIMOS EVENTOS -->
    <section class="py-24 container mx-auto px-6 grid lg:grid-cols-3 gap-12">
        <!-- COLUNA DE NOTÍCIAS (2/3) -->
        <div class="lg:col-span-2">
            <div class="flex items-center justify-between mb-10 border-l-4 border-orange-500 pl-4">
                <h2 class="text-2xl font-black text-blue-900 uppercase italic tracking-tight">Notícias Dinâmicas</h2>
                <a href="{{ route('noticias.index') }}"
                    class="text-xs font-bold text-orange-600 hover:text-blue-900 transition flex items-center gap-1 uppercase">
                    Ver Todas <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                @forelse ($this->noticiasDinamicas as $noticia)
                    <a href="{{ route('noticias.show', $noticia) }}" class="block group">
                        <article
                            class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500 h-full flex flex-col">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ $noticia->imagem_capa }}" alt="{{ $noticia->titulo }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <span
                                    class="absolute top-4 left-4 bg-sky-500 text-white text-[10px] font-black px-3 py-1.5 rounded-full uppercase tracking-widest shadow-lg">
                                    {{ $noticia->categoria ?? ($noticia->unidade?->nome ?? 'Notícias') }}
                                </span>
                                @if (count($noticia->galeria_urls) > 1)
                                    <span
                                        class="absolute bottom-3 right-3 bg-black/70 text-white text-[10px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1">
                                        <i data-lucide="images" class="w-3 h-3"></i>
                                        {{ count($noticia->galeria_urls) }}
                                    </span>
                                @endif
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3
                                        class="text-lg font-bold text-blue-900 leading-snug group-hover:text-orange-500 transition-colors italic">
                                        {{ $noticia->titulo }}
                                    </h3>
                                    @if ($noticia->resumo)
                                        <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $noticia->resumo }}</p>
                                    @endif
                                </div>
                                <div
                                    class="mt-6 flex flex-wrap items-center gap-4 text-[10px] text-slate-500 border-t pt-4 font-bold uppercase tracking-tighter">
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
                @empty
                    <p class="text-sm text-slate-500 italic">Nenhuma notícia em destaque no momento.</p>
                @endforelse
            </div>
        </div>

        <!-- COLUNA DE EVENTOS ISOLADA COM @island (Livewire v4) -->
        <div class="space-y-8">
            <h2
                class="text-2xl font-black text-blue-900 uppercase italic border-l-4 border-cyan-500 pl-4 tracking-tight">
                Próximos Eventos
            </h2>

            @island(name: 'eventos')
                <div class="bg-slate-50 p-6 rounded-[2rem] border border-slate-100 italic shadow-inner">
                    <!-- Filtros -->
                    <div class="flex flex-wrap gap-2 mb-8">
                        <button type="button" wire:click="setEventFilter('all')"
                            class="{{ $eventoFilter === 'all' ? 'bg-blue-900 text-white shadow-lg' : 'bg-white text-slate-600 hover:bg-slate-200' }} px-4 py-2 rounded-full text-[10px] font-bold uppercase transition-all duration-300">
                            Todos
                        </button>
                        @foreach ($this->eventoCategorias as $cat)
                            <button type="button" wire:click="setEventFilter('{{ $cat->slug }}')"
                                class="{{ $eventoFilter === $cat->slug ? 'bg-blue-900 text-white shadow-lg' : 'bg-white text-slate-600 hover:bg-slate-200' }} px-4 py-2 rounded-full text-[10px] font-bold uppercase transition-all duration-300">
                                {{ $cat->nome }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Lista de Eventos (usa data-loading do Livewire v4 para feedback visual) -->
                    <div class="grid grid-cols-1 gap-4 overflow-y-auto max-h-[600px] pr-2 custom-scrollbar transition-opacity data-[loading]:opacity-50"
                        wire:loading.attr="data-loading" wire:target="setEventFilter">
                        @forelse ($this->eventos as $evento)
                            <div wire:key="evento-{{ $evento->id }}"
                                class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition">
                                @if ($evento->url)
                                    <a href="{{ $evento->url }}" target="_blank" rel="noopener noreferrer"
                                        class="block">
                                @endif
                                <img src="{{ $evento->imagem_url }}" alt="{{ $evento->titulo }}"
                                    class="w-full h-32 object-cover">
                                <div class="p-4">
                                    <h4
                                        class="text-xs font-black text-blue-900 uppercase italic leading-tight group-hover:text-orange-500 transition">
                                        {{ $evento->titulo }}
                                    </h4>
                                    <span class="text-[9px] text-slate-400 font-bold uppercase">
                                        {{ $evento->categoria->nome }}
                                    </span>
                                </div>
                                @if ($evento->url)
                                    </a>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 text-center py-6">Nenhum evento nesta categoria.</p>
                        @endforelse
                    </div>
                </div>
            @endisland
        </div>
    </section>

    <!-- 7. PARCEIROS (Marquee Infinito) -->
    @if ($this->parceiros->isNotEmpty())
        <section class="py-16 bg-white border-y border-slate-100 overflow-hidden">
            <div class="container mx-auto px-6 mb-10">
                <h4 class="text-center text-slate-400 font-bold text-xs uppercase tracking-[0.3em]">
                    Parceiros Institucionais
                </h4>
            </div>
            <div class="relative flex overflow-hidden group">
                <div class="animate-marquee flex items-center space-x-16 py-4">
                    @for ($i = 0; $i < 4; $i++)
                        @foreach ($this->parceiros as $parceiro)
                            @if ($parceiro->url)
                                <a href="{{ $parceiro->url }}" target="_blank" rel="noopener noreferrer"
                                    class="shrink-0">
                                    <img src="{{ $parceiro->logo_url }}" alt="{{ $parceiro->nome }}"
                                        class="h-10 partner-logo">
                                </a>
                            @else
                                <img src="{{ $parceiro->logo_url }}" alt="{{ $parceiro->nome }}"
                                    class="h-10 partner-logo shrink-0">
                            @endif
                        @endforeach
                    @endfor
                </div>
            </div>
        </section>
    @endif
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #ff8a00;
    }
</style>

{{-- No Livewire v4 SFC, a tag <script> funciona diretamente sem precisar de @script --}}
<script>
    const initWelcomeWidgets = () => {
        const el = document.querySelector('.mySwiper');
        if (el && !el.swiper && typeof Swiper !== 'undefined') {
            new Swiper(el, {
                loop: true,
                autoplay: {
                    delay: 6000,
                    disableOnInteraction: false
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev"
                },
            });
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    };

    initWelcomeWidgets();

    document.addEventListener('livewire:navigated', initWelcomeWidgets);
    Livewire.hook('morph.updated', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
