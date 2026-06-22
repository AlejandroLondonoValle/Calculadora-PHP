{{-- resources/views/calculadora.blade.php --}}
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Inteligente | LovalTech</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .font-mono-calc {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
</head>

<body class="bg-[#0B0F19] text-slate-200 min-h-screen flex items-center justify-center p-4 antialiased">

    <div
        class="w-full max-w-md bg-slate-900/60 border border-slate-800 p-6 rounded-3xl shadow-2xl relative overflow-hidden backdrop-blur-md">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
                <span class="text-sky-500 font-bold text-lg">&lt; Cyber Calculadora /&gt;</span>

            </div>
            <a href="{{ route('calculadora.historial') }}"
                class="inline-flex items-center gap-2 bg-slate-800/80 hover:bg-slate-700/80 text-sky-400 text-xs font-semibold px-3 py-2 rounded-xl border border-slate-700/50 transition-all">
                <i data-lucide="history" class="w-3.5 h-3.5"></i> Historial
            </a>
        </div>

        @if ($errors->any() || session('error'))
            <div class="mb-4 p-4 bg-red-500/10 border border-red-500/20 text-red-400 rounded-xl text-xs space-y-1">
                @if (session('error'))
                    <p class="font-medium">{{ session('error') }}</p>
                @endif
                @if ($errors->any())
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        @isset($resultado)
            <div class="mb-5 p-4 bg-slate-950/80 border border-sky-500/30 rounded-2xl text-right animate-fade-in">
                <div class="text-xs text-slate-500 font-mono-calc tracking-wide">
                    {{ $numero1 }}
                    @if ($simbolo == 'suma')
                        +
                    @elseif($simbolo == 'resta')
                        -
                    @elseif($simbolo == 'multiplicacion')
                        *
                    @elseif($simbolo == 'division')
                        /
                    @elseif($simbolo == 'modulo')
                        %
                    @else
                        {{ $simbolo }}
                    @endif
                    {{ $numero2 }}
                </div>
                <div class="text-2xl font-bold text-sky-400 font-mono-calc mt-1">
                    = {{ (float) $resultado }}
                </div>
            </div>
        @endisset

        <form action="{{ route('calculadora.calcular') }}" method="POST" id="calcForm" class="space-y-4">
            @csrf

            <div class="grid grid-cols-12 gap-3">
                <div class="col-span-5 space-y-1">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block pl-1">Num
                        1</label>
                    <input type="number" step="any" name="numero1" id="numero1" value="{{ old('numero1') }}"
                        required readonly
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2.5 text-center text-sm font-mono-calc font-bold text-white focus:outline-none focus:border-sky-500 transition-colors cursor-pointer">
                </div>

                <div class="col-span-2 space-y-1">
                    <label
                        class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block text-center">Op</label>
                    <select name="operacion" id="operacion" required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl py-2.5 text-center text-sm font-mono-calc font-bold text-sky-400 focus:outline-none focus:border-sky-500 transition-colors appearance-none cursor-pointer">
                        <option value="suma" {{ old('operacion') == 'suma' ? 'selected' : '' }}>+</option>
                        <option value="resta" {{ old('operacion') == 'resta' ? 'selected' : '' }}>-</option>
                        <option value="multiplicacion" {{ old('operacion') == 'multiplicacion' ? 'selected' : '' }}>*
                        </option>
                        <option value="division" {{ old('operacion') == 'division' ? 'selected' : '' }}>/</option>
                        <option value="modulo" {{ old('operacion') == 'modulo' ? 'selected' : '' }}>%</option>
                    </select>
                </div>

                <div class="col-span-5 space-y-1">
                    <label
                        class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block text-right pr-1">Num
                        2</label>
                    <input type="number" step="any" name="numero2" id="numero2" value="{{ old('numero2') }}"
                        required readonly
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2.5 text-center text-sm font-mono-calc font-bold text-white focus:outline-none focus:border-sky-500 transition-colors cursor-pointer">
                </div>
            </div>

            <div class="text-center text-[11px] font-medium text-slate-500" id="campoActivoInfo">
                Haga clic en un campo numérico para ingresar datos
            </div>

            <div class="grid grid-cols-4 gap-2 pt-2">
                <button type="button" onclick="pressKey('7')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">7</button>
                <button type="button" onclick="pressKey('8')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">8</button>
                <button type="button" onclick="pressKey('9')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">9</button>

                <div class="relative group">
                    <button type="button" onclick="setOp('division')"
                        class="w-full bg-slate-800 hover:bg-slate-700 font-mono-calc text-base font-bold py-3 rounded-xl text-sky-400 transition-colors cursor-pointer">/</button>
                    <span
                        class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity bg-slate-950 text-sky-400 text-[10px] font-bold px-2 py-1 rounded-md border border-slate-800 shadow-xl whitespace-nowrap z-30">
                        División (/)
                    </span>
                </div>

                <button type="button" onclick="pressKey('4')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">4</button>
                <button type="button" onclick="pressKey('5')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">5</button>
                <button type="button" onclick="pressKey('6')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">6</button>

                <div class="relative group">
                    <button type="button" onclick="setOp('multiplicacion')"
                        class="w-full bg-slate-800 hover:bg-slate-700 font-mono-calc text-base font-bold py-3 rounded-xl text-sky-400 transition-colors cursor-pointer">*</button>
                    <span
                        class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity bg-slate-950 text-sky-400 text-[10px] font-bold px-2 py-1 rounded-md border border-slate-800 shadow-xl whitespace-nowrap z-30">
                        Multiplicación (*)
                    </span>
                </div>

                <button type="button" onclick="pressKey('1')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">1</button>
                <button type="button" onclick="pressKey('2')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">2</button>
                <button type="button" onclick="pressKey('3')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">3</button>

                <div class="relative group">
                    <button type="button" onclick="setOp('resta')"
                        class="w-full bg-slate-800 hover:bg-slate-700 font-mono-calc text-base font-bold py-3 rounded-xl text-sky-400 transition-colors cursor-pointer">-</button>
                    <span
                        class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity bg-slate-950 text-sky-400 text-[10px] font-bold px-2 py-1 rounded-md border border-slate-800 shadow-xl whitespace-nowrap z-30">
                        Resta (-)
                    </span>
                </div>

                <button type="button" onclick="pressKey('..')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">.</button>
                <button type="button" onclick="pressKey('0')"
                    class="bg-slate-800/50 hover:bg-slate-700/60 font-mono-calc text-base font-bold py-3 rounded-xl transition-colors cursor-pointer text-white">0</button>
                <button type="button" onclick="pressKey('delete')"
                    class="bg-red-500/10 hover:bg-red-500/20 font-mono-calc text-sm font-bold py-3 rounded-xl text-red-400 transition-colors cursor-pointer flex items-center justify-center"><i
                        data-lucide="delete" class="w-4 h-4"></i></button>

                <div class="relative group">
                    <button type="button" onclick="setOp('suma')"
                        class="w-full bg-slate-800 hover:bg-slate-700 font-mono-calc text-base font-bold py-3 rounded-xl text-sky-400 transition-colors cursor-pointer">+</button>
                    <span
                        class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity bg-slate-950 text-sky-400 text-[10px] font-bold px-2 py-1 rounded-md border border-slate-800 shadow-xl whitespace-nowrap z-30">
                        Suma (+)
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <a href="{{ route('calculadora.index') }}"
                    class="w-full bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white font-medium text-sm py-3 px-4 rounded-xl transition-all border border-slate-700/40 flex items-center justify-center gap-2 text-decoration-none">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </a>
                <button type="submit"
                    class="w-full bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm py-3 px-4 rounded-xl transition-all shadow-lg shadow-sky-600/10 flex items-center justify-center gap-2 cursor-pointer">
                    <i data-lucide="equal" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>

    <script>
        let inputActivo = 'numero1';
        const num1 = document.getElementById('numero1');
        const num2 = document.getElementById('numero2');
        const opSelect = document.getElementById('operacion');
        const info = document.getElementById('campoActivoInfo');

        // Resaltar visualmente qué campo tiene foco
        function actualizarFoco() {
            if (inputActivo === 'numero1') {
                num1.classList.add('border-sky-500', 'bg-slate-950');
                num2.classList.remove('border-sky-500');
                info.innerText = "Ingresando datos en: Primer Número";
            } else {
                num2.classList.add('border-sky-500', 'bg-slate-950');
                num1.classList.remove('border-sky-500');
                info.innerText = "Ingresando datos en: Segundo Número";
            }
        }

        num1.addEventListener('click', () => {
            inputActivo = 'numero1';
            actualizarFoco();
        });
        num2.addEventListener('click', () => {
            inputActivo = 'numero2';
            actualizarFoco();
        });

        // Función para escribir desde el pad numérico de pantalla
        function pressKey(val) {
            let currentInput = (inputActivo === 'numero1') ? num1 : num2;

            if (val === 'delete') {
                currentInput.value = currentInput.value.slice(0, -1);
            } else {
                // Prevenir múltiples puntos decimales
                if (val === '.' && currentInput.value.includes('.')) return;
                currentInput.value += val;
            }
        }

        // Permitir cambiar la operación directamente desde los botones del pad
        function setOp(opValue) {
            opSelect.value = opValue;
            // Después de elegir operación, cambiamos automáticamente al número 2 para agilizar
            inputActivo = 'numero2';
            actualizarFoco();
        }

        // Inicializar foco al cargar
        actualizarFoco();
        lucide.createIcons();
    </script>
</body>

</html>
