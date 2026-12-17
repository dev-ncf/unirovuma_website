<?php

use Livewire\Component;
use App\Models\Direcao;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public $membros;

    public function mount()
    {
        $this->membros = Direcao::orderBy('id')->get();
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
                        Estrutura Institucional
                    </span>
                    <h1 class="text-2xl md:text-4xl font-black tracking-tight">
                        Organograma Geral
                    </h1>
                    <p class="text-xs md:text-sm text-blue-200 max-w-2xl leading-relaxed">
                        Estrutura hierárquica e composição dos órgãos de direcção da instituição.
                    </p>
                </div>
            </div>

            <!-- Secção do Fluxograma -->
            <div class="bg-slate-50/80 p-8 md:p-12">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-10">
                    <h3 class="text-lg font-bold text-blue-900 flex items-center gap-2">
                        <i data-lucide="network" class="w-5 h-5 text-yellow-500"></i>
                        Estrutura Hierárquica
                    </h3>
                    <span class="text-xs font-semibold text-slate-400">
                        {{ $membros->count() }} {{ $membros->count() === 1 ? 'cargo' : 'cargos' }}
                    </span>
                </div>

                @if ($membros->isNotEmpty())
                    @php
                        // Se existir a coluna 'ordem' na tabela, agrupa e ordena por ela; caso contrário, segue a ordem de registo (1, 2, 3...)
                        $niveis = $membros
                            ->values()
                            ->groupBy(function ($item, $index) {
                                $attrs = $item->getAttributes();
                                return (array_key_exists('ordem', $attrs) && $attrs['ordem'] !== null)
                                    ? (int) $attrs['ordem']
                                    : ($index + 1);
                            })
                            ->sortKeys();
                    @endphp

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

                                            <!-- Conector Superior (Mobile) -->
                                            @if (!($isFirstLevel && $loop->first))
                                                <div class="flex md:hidden flex-col items-center shrink-0">
                                                    <div class="w-0.5 h-6 bg-blue-900/30"></div>
                                                    <div class="w-0 h-0 border-x-[5px] border-x-transparent border-t-[6px] border-t-blue-900/50"></div>
                                                </div>
                                            @endif

                                            <!-- Conector Superior (Desktop) -->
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

                                            <!-- Cartão do Membro -->
                                            <div class="w-full flex-1 bg-white rounded-2xl border {{ $isFirstLevel ? 'border-blue-900/30 ring-4 ring-blue-900/5' : 'border-slate-200/90' }} p-5 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col items-center justify-center text-center relative overflow-hidden">
                                                <!-- Faixa superior -->
                                                <div class="h-1.5 w-full {{ $isFirstLevel ? 'bg-[#00225a]' : 'bg-gradient-to-r from-[#00225a] to-yellow-500' }} absolute top-0 left-0"></div>

                                                <!-- Posição -->
                                                <span class="absolute top-3 right-3 text-[10px] font-black text-slate-300">
                                                    #{{ $ordem }}
                                                </span>

                                                <!-- Foto ou Iniciais -->
                                                @if (!empty($membro->foto))
                                                    <img src="{{ asset('storage/' . $membro->foto) }}"
                                                        alt="{{ $membro->nome_completo }}"
                                                        class="{{ $isFirstLevel ? 'w-20 h-20' : 'w-16 h-16' }} rounded-full object-cover border-4 border-slate-50 shadow ring-2 ring-blue-900/10 mb-3 mt-1">
                                                @else
                                                    <div class="{{ $isFirstLevel ? 'w-20 h-20 text-xl' : 'w-16 h-16 text-lg' }} rounded-full bg-gradient-to-br from-[#00225a] to-blue-800 text-white flex items-center justify-center font-bold shadow border-4 border-white ring-2 ring-blue-900/10 mb-3 mt-1">
                                                        {{ mb_strtoupper(mb_substr($membro->nome_completo ?? '', 0, 2)) }}
                                                    </div>
                                                @endif

                                                <!-- Cargo -->
                                                @if (!empty($membro->cargo))
                                                    <span class="inline-block px-2.5 py-0.5 rounded-full {{ $isFirstLevel ? 'bg-blue-900 text-white' : 'bg-yellow-500/15 text-yellow-700' }} text-[10px] font-black uppercase tracking-wider mb-1.5">
                                                        {{ $membro->cargo }}
                                                    </span>
                                                @endif

                                                <!-- Nome Completo -->
                                                <h4 class="font-bold text-slate-900 text-sm leading-snug">
                                                    {{ $membro->nome_completo }}
                                                </h4>
                                            </div>

                                            <!-- Conector Inferior (Desktop) -->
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
                @else
                    <div class="text-center py-12 bg-white rounded-2xl border border-slate-200/80">
                        <i data-lucide="users" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                        <p class="text-sm font-semibold text-slate-500">Nenhum membro registado no organograma geral.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</div>