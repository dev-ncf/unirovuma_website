<?php

use App\Models\UnidadeNoticia;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    public UnidadeNoticia $noticia;

    public function mount(UnidadeNoticia $noticia): void
    {
        $this->noticia = $noticia->load('unidade');

        $sessionKey = 'noticia_vista_' . $noticia->id;
        if (Schema::hasColumn('unidade_noticias', 'visualizacoes') && !session()->has($sessionKey)) {
            $this->noticia->increment('visualizacoes');
            session()->put($sessionKey, true);
        }
    }

    #[Computed]
    public function relacionadas()
    {
        return UnidadeNoticia::with('unidade')
            ->where('id', '!=', $this->noticia->id)
            ->when(Schema::hasColumn('unidade_noticias', 'ativo'), fn ($q) => $q->where('ativo', true))
            ->orderByDesc('data')
            ->take(4)
            ->get();
    }
};
?>

<div class="py-12 bg-slate-50 min-h-screen"
    x-data="{
        imagens: @js($noticia->galeria_urls),
        indexAtivo: 0,
        lightbox: false,
        anterior() { this.indexAtivo = (this.indexAtivo - 1 + this.imagens.length) % this.imagens.length },
        proximo() { this.indexAtivo = (this.indexAtivo + 1) % this.imagens.length }
    }"
    @keydown.escape.window="lightbox = false"
    @keydown.arrow-left.window="if (lightbox) anterior()"
    @keydown.arrow-right.window="if (lightbox) proximo()">

    <div class="container mx-auto px-6">
        <!-- Breadcrumb -->
        <nav class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-6 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-900">Início</a>
            <span>/</span>
            <span class="text-orange-600">{{ $noticia->unidade?->nome ?? 'Notícias' }}</span>
        </nav>

        <div class="grid lg:grid-cols-3 gap-12">
            <!-- CONTEÚDO PRINCIPAL -->
            <article class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden p-6 md:p-10">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    @if ($noticia->categoria)
                        <span class="bg-blue-900 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase">
                            {{ $noticia->categoria }}
                        </span>
                    @endif
                    @if ($noticia->unidade)
                        <span class="bg-orange-100 text-orange-700 text-[10px] font-black px-3 py-1 rounded-full uppercase">
                            {{ $noticia->unidade->nome }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl md:text-4xl font-black text-blue-900 leading-tight mb-6 italic">
                    {{ $noticia->titulo }}
                </h1>

                <div class="flex flex-wrap items-center gap-6 text-xs text-slate-500 font-bold uppercase border-y border-slate-100 py-3 mb-8">
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="calendar" class="w-4 h-4 text-orange-500"></i>
                        {{ optional($noticia->data)->translatedFormat('d F Y') }}
                    </span>
                    @if (!empty($noticia->autor))
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="user" class="w-4 h-4 text-orange-500"></i>
                            {{ $noticia->autor }}
                        </span>
                    @endif
                    @if (isset($noticia->visualizacoes))
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="eye" class="w-4 h-4 text-orange-500"></i>
                            {{ $noticia->visualizacoes }} visualizações
                        </span>
                    @endif
                </div>

                <!-- GALERIA DE MÚLTIPLAS IMAGENS -->
                <template x-if="imagens.length > 0">
                    <div class="mb-8">
                        <div class="relative rounded-2xl overflow-hidden bg-slate-900 aspect-video group">
                            <img :src="imagens[indexAtivo]" alt="{{ $noticia->titulo }}"
                                @click="lightbox = true"
                                class="w-full h-full object-cover cursor-zoom-in transition duration-300">

                            <button type="button" @click="lightbox = true"
                                class="absolute top-4 right-4 bg-black/60 hover:bg-black/80 text-white p-2.5 rounded-full transition"
                                title="Ampliar imagem">
                                <i data-lucide="maximize-2" class="w-4 h-4"></i>
                            </button>

                            <template x-if="imagens.length > 1">
                                <div>
                                    <button type="button" @click="anterior()"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/80 text-white p-2 rounded-full transition">
                                        <i data-lucide="chevron-left" class="w-5 h-5"></i>
                                    </button>
                                    <button type="button" @click="proximo()"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/80 text-white p-2 rounded-full transition">
                                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                                    </button>
                                    <span class="absolute bottom-3 right-4 bg-black/70 text-white text-xs font-bold px-3 py-1 rounded-full"
                                        x-text="`${indexAtivo + 1} / ${imagens.length}`"></span>
                                </div>
                            </template>
                        </div>

                        <template x-if="imagens.length > 1">
                            <div class="grid grid-cols-4 sm:grid-cols-6 gap-3 mt-4">
                                <template x-for="(img, idx) in imagens" :key="idx">
                                    <button type="button" @click="indexAtivo = idx"
                                        :class="indexAtivo === idx ? 'ring-2 ring-orange-500 opacity-100' : 'opacity-60 hover:opacity-100'"
                                        class="rounded-xl overflow-hidden aspect-square border border-slate-200 transition">
                                        <img :src="img" class="w-full h-full object-cover">
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Resumo -->
                @if ($noticia->resumo)
                    <p class="text-base md:text-lg font-medium text-slate-600 border-l-4 border-orange-500 pl-4 mb-6 leading-relaxed">
                        {{ $noticia->resumo }}
                    </p>
                @endif

                <!-- Conteúdo Completo -->
                @if ($noticia->conteudo)
                    <div class="prose max-w-none text-slate-700 leading-relaxed space-y-4">
                        {!! $noticia->conteudo !!}
                    </div>
                @endif
            </article>

            <!-- SIDEBAR: OUTRAS NOTÍCIAS -->
            <aside class="space-y-6">
                <h2 class="text-xl font-black text-blue-900 uppercase italic border-l-4 border-orange-500 pl-3">
                    Outras Notícias
                </h2>
                <div class="space-y-4">
                    @foreach ($this->relacionadas as $item)
                        <a href="{{ route('noticias.show', $item) }}"
                            class="flex gap-4 bg-white p-3 rounded-2xl border border-slate-100 hover:shadow-md transition group">
                            <img src="{{ $item->imagem_capa }}" alt="{{ $item->titulo }}"
                                class="w-20 h-20 rounded-xl object-cover shrink-0">
                            <div class="flex flex-col justify-center">
                                <span class="text-[10px] font-bold text-orange-600 uppercase">
                                    {{ optional($item->data)->translatedFormat('d M Y') }}
                                </span>
                                <h3 class="text-xs font-bold text-blue-900 group-hover:text-orange-500 line-clamp-2 mt-1">
                                    {{ $item->titulo }}
                                </h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </div>

    <!-- MODAL LIGHTBOX -->
    <div x-show="lightbox" x-transition.opacity style="display: none;"
        class="fixed inset-0 z-50 bg-black/95 flex items-center justify-center p-4">
        <button type="button" @click="lightbox = false" class="absolute top-6 right-6 text-white/80 hover:text-white p-2">
            <i data-lucide="x" class="w-8 h-8"></i>
        </button>
        <button type="button" x-show="imagens.length > 1" @click="anterior()" class="absolute left-4 text-white/80 hover:text-white p-3">
            <i data-lucide="chevron-left" class="w-10 h-10"></i>
        </button>
        <img :src="imagens[indexAtivo]" class="max-h-[88vh] max-w-[90vw] object-contain rounded-lg shadow-2xl">
        <button type="button" x-show="imagens.length > 1" @click="proximo()" class="absolute right-4 text-white/80 hover:text-white p-3">
            <i data-lucide="chevron-right" class="w-10 h-10"></i>
        </button>
    </div>
</div>

<script>
    if (window.lucide) lucide.createIcons();
</script>