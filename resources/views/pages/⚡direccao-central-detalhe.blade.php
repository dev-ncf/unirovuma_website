<?php
use Livewire\Component;
use App\Models\DireccaoCentral;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public $slug;
    public $direccao;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->direccao = DireccaoCentral::where('slug', $slug)->firstOrFail();
    }
};
?>

<div class="bg-slate-50 min-h-screen py-12 font-sans">
    <div class="container mx-auto px-4 max-w-5xl">

        <!-- Voltar -->
        <div class="mb-6">
            <a href="/"
                class="text-xs font-bold text-blue-900 hover:text-yellow-500 transition inline-flex items-center gap-1.5">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar à Página Inicial
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">

            <!-- Cabeçalho Institucional -->
            <div class="bg-gradient-to-r from-[#00225a] to-blue-900 p-8 md:p-12 text-white relative overflow-hidden">
                <div class="absolute right-0 bottom-0 w-64 h-64 bg-yellow-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative z-10 space-y-3">
                    <span class="bg-yellow-500 text-white text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full inline-block">
                        Direcção Central
                    </span>
                    <h1 class="text-2xl md:text-4xl font-black tracking-tight">
                        {{ $direccao->nome }}
                    </h1>

                    <div class="flex flex-wrap gap-6 text-xs text-blue-200 font-medium pt-2">
                        @if ($direccao->localizacao)
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="map-pin" class="w-4 h-4 text-yellow-400"></i> {{ $direccao->localizacao }}
                            </span>
                        @endif
                        @if ($direccao->email)
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="mail" class="w-4 h-4 text-yellow-400"></i> {{ $direccao->email }}
                            </span>
                        @endif
                        @if ($direccao->telefone)
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="phone" class="w-4 h-4 text-yellow-400"></i> {{ $direccao->telefone }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Corpo da Página -->
            <div class="p-8 md:p-12 grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Descrição e Atribuições -->
                <div class="{{ $direccao->diretor ? 'lg:col-span-2' : 'lg:col-span-3' }} space-y-6">
                    <h3 class="text-lg font-bold text-blue-900 border-b border-slate-200 pb-2.5 flex items-center gap-2">
                        <i data-lucide="info" class="w-5 h-5 text-yellow-500"></i> Atribuições e Serviços
                    </h3>
                    <div class="prose max-w-none text-slate-700 text-sm leading-relaxed space-y-4">
                        {!! $direccao->sobre !!}
                    </div>

                    <!-- Documentos e Minutas Úteis -->
                    @if (!empty($direccao->documentos))
                        <div class="pt-6 border-t border-slate-200 space-y-3">
                            <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider">Formulários e Minutas</h4>
                            <div class="space-y-2">
                                @foreach ($direccao->documentos as $doc)
                                    <a href="{{ asset('storage/' . $doc) }}" target="_blank"
                                        class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-blue-900 hover:bg-slate-100 hover:border-blue-300 transition">
                                        <span class="flex items-center gap-2">
                                            <i data-lucide="file-text" class="w-4 h-4 text-yellow-500"></i>
                                            Descarregar Documento / Minuta
                                        </span>
                                        <i data-lucide="download" class="w-4 h-4 text-slate-400"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Perfil do Diretor (Sidebar) -->
                @if ($direccao->diretor)
                    <div class="space-y-4 bg-slate-50 p-6 rounded-2xl border border-slate-200/80 h-fit text-center">
                        @if ($direccao->diretor_foto)
                            <img src="{{ asset('storage/' . $direccao->diretor_foto) }}" alt="{{ $direccao->diretor }}"
                                class="w-28 h-28 object-cover rounded-full mx-auto border-4 border-white shadow-md">
                        @else
                            <div class="w-28 h-28 bg-gradient-to-br from-[#00225a] to-blue-800 text-white rounded-full mx-auto flex items-center justify-center font-bold text-2xl shadow-md border-4 border-white">
                                {{ mb_strtoupper(mb_substr($direccao->diretor, 0, 2)) }}
                            </div>
                        @endif

                        <div>
                            <span class="inline-block px-3 py-0.5 rounded-full bg-yellow-500/15 text-yellow-700 text-[10px] font-black uppercase tracking-wider">
                                Diretor(a)
                            </span>
                            <h4 class="font-bold text-slate-900 text-base mt-2">{{ $direccao->diretor }}</h4>
                        </div>

                        @if ($direccao->email)
                            <div class="pt-3 border-t border-slate-200 text-xs text-slate-600">
                                <a href="mailto:{{ $direccao->email }}" class="text-blue-900 hover:underline font-medium">
                                    {{ $direccao->email }}
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

            </div>

            <!-- Secção de Fluxograma / Organograma -->
            @if (!empty($direccao->organograma))
                @php
                    $niveis = collect($direccao->organograma)
                        ->sortBy(fn ($item) => (int) ($item['ordem'] ?? 999))
                        ->groupBy(fn ($item) => (int) ($item['ordem'] ?? 999));
                @endphp

                <div class="bg-slate-50/80 border-t border-slate-200/80 p-8 md:p-12">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-10">
                        <h3 class="text-lg font-bold text-blue-900 flex items-center gap-2">
                            <i data-lucide="network" class="w-5 h-5 text-yellow-500"></i>
                            Organograma da Direcção
                        </h3>
                        <span class="text-xs font-semibold text-slate-400">
                            Estrutura Hierárquica
                        </span>
                    </div>

                    <!-- Fluxograma -->
                    <div class="overflow-x-auto pb-4">
                        <div class="flex flex-col items-center min-w-full">
                            @foreach ($niveis as $ordem => $grupo)
                                @php
                                    $isFirstLevel = $loop->first;
                                    $isLastLevel = $loop->last;
                                    $countInLevel = $grupo->count();
                                @endphp

                                <div class="w-full flex flex-col md:flex-row items-center md:items-stretch justify-center">
                                    @foreach ($grupo as $membro)
                                        <div class="flex flex-col items-center w-full max-w-[260px] md:w-60 md:flex-1 md:px-3">

                                            <!-- Conector Superior (Mobile: fluxo vertical contínuo) -->
                                            @if (!($isFirstLevel && $loop->first))
                                                <div class="flex md:hidden flex-col items-center shrink-0">
                                                    <div class="w-0.5 h-6 bg-blue-900/30"></div>
                                                    <div class="w-0 h-0 border-x-[5px] border-x-transparent border-t-[6px] border-t-blue-900/50"></div>
                                                </div>
                                            @endif

                                            <!-- Conector Superior (Desktop: árvore hierárquica com ramificações) -->
                                            @if (!$isFirstLevel)
                                                <div class="hidden md:flex flex-col items-center relative w-full h-8 shrink-0">
                                                    @if ($countInLevel > 1)
                                                        @if (!$loop->first)
                                                            <div class="absolute top-0 left-0 w-1/2 h-0.5 bg-blue-900/30"></div>
                                                        @endif
                                                        @if (!$loop->last)
                                                            <div class="absolute top-0 right-0 w-1/2 h-0.5 bg-blue-900/30"></div>
                                                        @endif
                                                    @endif
                                                    <div class="w-0.5 flex-1 bg-blue-900/30"></div>
                                                    <div class="w-0 h-0 border-x-[5px] border-x-transparent border-t-[6px] border-t-blue-900/50"></div>
                                                </div>
                                            @endif

                                            <!-- Nó / Cartão do Fluxograma -->
                                            <div class="w-full flex-1 bg-white rounded-2xl border {{ $isFirstLevel ? 'border-blue-900/30 ring-4 ring-blue-900/5' : 'border-slate-200/90' }} p-5 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col items-center justify-center text-center relative overflow-hidden">
                                                <!-- Faixa superior de destaque -->
                                                <div class="h-1.5 w-full {{ $isFirstLevel ? 'bg-[#00225a]' : 'bg-gradient-to-r from-[#00225a] to-yellow-500' }} absolute top-0 left-0"></div>

                                                <!-- Badge da Ordem -->
                                                <span class="absolute top-3 right-3 text-[10px] font-black text-slate-300">
                                                    #{{ $ordem }}
                                                </span>

                                                <!-- Foto ou Iniciais -->
                                                @if (!empty($membro['foto']))
                                                    <img src="{{ asset('storage/' . $membro['foto']) }}"
                                                        alt="{{ $membro['nome'] }}"
                                                        class="{{ $isFirstLevel ? 'w-20 h-20' : 'w-16 h-16' }} rounded-full object-cover border-4 border-slate-50 shadow ring-2 ring-blue-900/10 mb-3 mt-1">
                                                @else
                                                    <div class="{{ $isFirstLevel ? 'w-20 h-20 text-xl' : 'w-16 h-16 text-lg' }} rounded-full bg-gradient-to-br from-[#00225a] to-blue-800 text-white flex items-center justify-center font-bold shadow border-4 border-white ring-2 ring-blue-900/10 mb-3 mt-1">
                                                        {{ mb_strtoupper(mb_substr($membro['nome'] ?? '', 0, 2)) }}
                                                    </div>
                                                @endif

                                                <!-- Cargo / Função -->
                                                @if (!empty($membro['cargo']))
                                                    <span class="inline-block px-2.5 py-0.5 rounded-full {{ $isFirstLevel ? 'bg-blue-900 text-white' : 'bg-yellow-500/15 text-yellow-700' }} text-[10px] font-black uppercase tracking-wider mb-1.5">
                                                        {{ $membro['cargo'] }}
                                                    </span>
                                                @endif

                                                <!-- Nome -->
                                                <h4 class="font-bold text-slate-900 text-sm leading-snug">
                                                    {{ $membro['nome'] }}
                                                </h4>
                                            </div>

                                            <!-- Conector Inferior (Desktop: junta o nível para o próximo nível abaixo) -->
                                            @if (!$isLastLevel)
                                                <div class="hidden md:flex flex-col items-center relative w-full h-8 shrink-0">
                                                    <div class="w-0.5 flex-1 bg-blue-900/30"></div>
                                                    @if ($countInLevel > 1)
                                                        @if (!$loop->first)
                                                            <div class="absolute bottom-0 left-0 w-1/2 h-0.5 bg-blue-900/30"></div>
                                                        @endif
                                                        @if (!$loop->last)
                                                            <div class="absolute bottom-0 right-0 w-1/2 h-0.5 bg-blue-900/30"></div>
                                                        @endif
                                                    @endif
                                                </div>
                                            @endif

                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>