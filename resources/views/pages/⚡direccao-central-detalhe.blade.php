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

            <!-- Secção de Organograma (Largura Total) -->
            @if (!empty($direccao->organograma))
                @php
                    $membros = collect($direccao->organograma)->sortBy(fn ($item) => (int) ($item['ordem'] ?? 999));
                @endphp

                <div class="bg-slate-50/70 border-t border-slate-200/80 p-8 md:p-12 space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <h3 class="text-lg font-bold text-blue-900 flex items-center gap-2">
                            <i data-lucide="network" class="w-5 h-5 text-yellow-500"></i>
                            Organograma e Equipa
                        </h3>
                        <span class="text-xs font-semibold text-slate-400">
                            {{ $membros->count() }} {{ $membros->count() === 1 ? 'membro' : 'membros' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($membros as $membro)
                            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col items-center text-center relative overflow-hidden group">
                                <!-- Barra decorativa superior -->
                                <div class="h-1 w-full bg-gradient-to-r from-[#00225a] via-blue-700 to-yellow-500 absolute top-0 left-0"></div>

                                <!-- Foto ou Iniciais -->
                                @if (!empty($membro['foto']))
                                    <img src="{{ asset('storage/' . $membro['foto']) }}"
                                        alt="{{ $membro['nome'] }}"
                                        class="w-24 h-24 rounded-full object-cover border-4 border-slate-50 shadow-md ring-2 ring-blue-900/10 mb-4 mt-1">
                                @else
                                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#00225a] to-blue-800 text-white flex items-center justify-center font-bold text-2xl shadow-md border-4 border-white ring-2 ring-blue-900/10 mb-4 mt-1">
                                        {{ mb_strtoupper(mb_substr($membro['nome'] ?? '', 0, 2)) }}
                                    </div>
                                @endif

                                <!-- Cargo / Função -->
                                @if (!empty($membro['cargo']))
                                    <span class="inline-block px-3 py-1 rounded-full bg-yellow-500/15 text-yellow-700 text-[10px] font-black uppercase tracking-wider mb-2">
                                        {{ $membro['cargo'] }}
                                    </span>
                                @endif

                                <!-- Nome -->
                                <h4 class="font-bold text-slate-900 text-base leading-snug">
                                    {{ $membro['nome'] }}
                                </h4>
                            </div>
                        @endforeach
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