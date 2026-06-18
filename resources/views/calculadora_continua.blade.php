<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>/
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #1e1e2f; }
        ::-webkit-scrollbar-thumb { background: #ab3bf6; border-radius: 10px; }
        .neon-glow { text-shadow: 0 0 10px rgba(6, 182, 212, 0.7), 0 0 20px rgba(6, 182, 212, 0.4); }
    </style>
</head>
<body class="bg-[#0f0f16] flex items-center justify-center min-h-screen p-4 antialiased">

    <div class="bg-[#181824] p-8 rounded-3xl shadow-[0_0_50px_rgba(0,0,0,0.6)] w-full max-w-md border border-purple-900/40 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-500 via-purple-500 to-pink-500"></div>
        <h1 class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400 mb-1 text-center tracking-wide">
           CALCULAMIN
        </h1>
        <p class="text-purple-300/50 text-[10px] uppercase font-bold tracking-widest text-center mb-6">
           Calcule e grave seu histórico!!
        </p>
        
        <div class="text-right text-4xl font-mono font-bold text-cyan-400 mb-6 p-5 bg-[#0a0a10] rounded-2xl border border-cyan-500/20 shadow-[inset_0_2px_10px_rgba(0,0,0,0.8)]">
            <span class="neon-glow">{{ number_format($ultimoAcumulado, 2, ',', '.') }}</span>
        </div>
        @if ($errors->any())
            <div class="bg-red-950/60 border border-red-500/40 text-red-300 p-3 rounded-xl mb-4 text-xs font-mono">
                @foreach ($errors->all() as $error)
                    <p>⚡ [ERR] {{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form action="/calcular-continua" method="POST" class="space-y-4">
            @csrf
            <div class="flex gap-3">
                <select name="operacao" class="bg-[#222235] border border-purple-900/40 rounded-xl p-4 text-cyan-400 font-mono font-bold text-xl cursor-pointer focus:outline-none focus:border-cyan-400 transition-colors">
                    <option value="soma" class="bg-[#181824]">+</option>
                    <option value="sub" class="bg-[#181824]">-</option>
                    <option value="mult" class="bg-[#181824]">*</option>
                    <option value="div" class="bg-[#181824]">/</option>
                </select>
                <input type="number" name="num" placeholder="0.00" step="any" required autocomplete="off" class="w-full bg-[#222235] border border-purple-900/40 rounded-xl p-4 text-white placeholder-gray-600 focus:outline-none focus:border-purple-400 font-mono text-lg transition-colors" value="{{ old('num') }}">
            </div>
            
            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-extrabold py-4 rounded-xl shadow-[0_4px_20px_rgba(124,58,237,0.3)] hover:shadow-[0_4px_25px_rgba(124,58,237,0.5)] transition-all duration-300 text-sm uppercase tracking-wider">
                Adicionar número
            </button>
        </form>
        <form action="/calculadora-continua/limpar" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="w-full bg-transparent hover:bg-red-500/10 text-purple-400/60 hover:text-red-400 border border-purple-900/20 hover:border-red-500/30 font-mono py-2 rounded-xl text-[11px] uppercase tracking-widest transition-all duration-300">
                Banco de memória
            </button>
        </form>
        <div class="mt-6 border-t border-purple-900/30 pt-4">
            <h3 class="font-bold text-[11px] text-purple-400/80 uppercase tracking-widest mb-3 font-mono">Histórico:</h3>
            
            @if($fita->isEmpty())
                <p class="text-gray-600 text-xs italic text-center py-4 font-mono">// sistema limpo</p>
            @else
                <div class="space-y-2 max-h-40 overflow-y-auto pr-1 font-mono text-xs">
                    <div class="flex justify-between text-gray-600 text-[10px] border-b border-purple-900/10 pb-1">
                        <span>[CORE_INIT]</span><span>0,00</span>
                    </div>
                
                    @foreach($fita as $linha)
                        <div class="flex justify-between py-1.5 border-b border-purple-900/10 text-gray-300 items-center">
                            <span class="text-gray-400 flex items-center gap-1.5">
                                @if($linha->operacao == 'soma') <span class="text-purple-400 font-bold">ADD</span>
                                @elseif($linha->operacao == 'sub') <span class="text-pink-500 font-bold">SUB</span>
                                @elseif($linha->operacao == 'mult') <span class="text-yellow-400 font-bold">MUT</span>
                                @elseif($linha->operacao == 'div') <span class="text-cyan-400 font-bold">DIV</span>
                                @endif
                                
                                <span class="text-gray-500 font-normal">>></span> 
                                <span class="text-white font-medium">{{ number_format($linha->valor, 2, ',', '.') }}</span>
                            </span>
                            <span class="text-cyan-400 font-semibold">-> {{ number_format($linha->acumulado, 2, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</body>
</html>