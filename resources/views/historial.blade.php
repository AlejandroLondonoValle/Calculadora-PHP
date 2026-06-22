{{-- resources/views/historial.blade.php --}}
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Operaciones | LovalTech</title>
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

<body class="bg-[#0B0F19] text-slate-200 min-h-screen flex items-center justify-center p-4 sm:p-6 antialiased">

    <div
        class="w-full max-w-2xl bg-slate-900/60 border border-slate-800 p-6 sm:p-8 rounded-3xl shadow-2xl relative overflow-hidden backdrop-blur-md">
        <div class="absolute -top-24 -left-24 w-48 h-48 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-800/60">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-sky-500/10 rounded-xl border border-sky-500/20 text-sky-400">
                    <i data-lucide="database" class="w-5 h-5"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white tracking-tight">Historial</h1>
                    <p class="text-xs text-slate-500 font-mono">Registros persistidos en base de datos</p>
                </div>
            </div>

            <a href="{{ route('calculadora.index') }}"
                class="inline-flex items-center gap-2 bg-slate-800/80 hover:bg-slate-700/80 text-slate-300 hover:text-white text-xs font-semibold px-4 py-2.5 rounded-xl border border-slate-700/50 transition-all self-start sm:self-auto">
                <i data-lucide="arrow-left" class="w-4 h-4 text-sky-400"></i> Volver a la Calculadora
            </a>
        </div>

        <div
            class="bg-slate-950/50 border border-slate-800/80 rounded-2xl p-4 mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3">

            <div class="space-y-1.5">
                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block pl-1">Tipo de
                    Operación</label>
                <div class="relative">
                    <select id="filtroOperacion" onchange="filtrarHistorial()"
                        class="w-full bg-slate-900 border border-slate-800/80 rounded-xl px-3 py-2 text-xs font-medium text-slate-300 focus:outline-none focus:border-sky-500 transition-colors appearance-none cursor-pointer">
                        <option value="todos">Todas las operaciones</option>
                        <option value="+">Suma (+)</option>
                        <option value="-">Resta (-)</option>
                        <option value="*">Multiplicación (*)</option>
                        <option value="/">División (/)</option>
                        <option value="%">Módulo (%)</option>
                    </select>
                    <i data-lucide="chevron-down"
                        class="w-3.5 h-3.5 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block pl-1">Buscar por
                    ID</label>
                <div class="relative">
                    <input type="number" id="buscarId" oninput="filtrarHistorial()" placeholder="Ej. 12"
                        class="w-full bg-slate-900 border border-slate-800/80 rounded-xl pl-8 pr-3 py-2 text-xs text-slate-300 placeholder-slate-600 focus:outline-none focus:border-sky-500 transition-colors">
                    <i data-lucide="search"
                        class="w-3.5 h-3.5 text-slate-600 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block pl-1">Ordenar
                    Registros</label>
                <div class="relative">
                    <select id="ordenarResultado" onchange="filtrarHistorial()"
                        class="w-full bg-slate-900 border border-slate-800/80 rounded-xl px-3 py-2 text-xs font-medium text-slate-300 focus:outline-none focus:border-sky-500 transition-colors appearance-none cursor-pointer">
                        <option value="id-asc">ID: Del 1 en adelante ↑</option>
                        <option value="id-desc">ID: Últimos creados ↓</option>
                        <option value="mayor-menor">Resultado: Mayor a Menor ↓</option>
                        <option value="menor-mayor">Resultado: Menor a Mayor ↑</option>
                    </select>
                    <i data-lucide="arrow-up-down"
                        class="w-3.5 h-3.5 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-800/60 bg-slate-950/20">
            <table class="w-full border-collapse text-left" id="tablaHistorial">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-950/80">
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400 w-20 text-center">ID
                        </th>
                        <th class="p-4 text-xs font-bold uppercase tracking-wider text-slate-400">Ecuación Calculada
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/50" id="cuerpoTabla">
                    @forelse ($operaciones as $op)
                        <tr class="item-historial hover:bg-slate-800/20 transition-colors" data-id="{{ $op->id }}"
                            data-simbolo="{{ $op->simbolo }}" data-resultado="{{ (float) $op->resultado }}">

                            <td class="p-4 text-center font-mono-calc text-xs text-slate-500 font-bold">
                                #{{ $op->id }}
                            </td>
                            <td class="p-4 font-mono-calc text-sm tracking-wide text-slate-200">
                                <span class="text-slate-400">{{ (float) $op->numero1 }}</span>
                                <span class="text-sky-400 font-bold mx-1">
                                    @if ($op->simbolo == 'suma')
                                        +
                                    @elseif($op->simbolo == 'resta')
                                        -
                                    @elseif($op->simbolo == 'multiplicacion')
                                        *
                                    @elseif($op->simbolo == 'division')
                                        /
                                    @elseif($op->simbolo == 'modulo')
                                        %
                                    @else
                                        {{ $op->simbolo }}
                                    @endif
                                </span>
                                <span class="text-slate-400">{{ (float) $op->numero2 }}</span>
                                <span class="text-emerald-400 font-bold ml-2">= {{ (float) $op->resultado }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr id="filaVaciaOriginal">
                            <td colspan="2" class="p-8 text-center text-sm text-slate-500">
                                <div class="flex flex-col items-center gap-2 justify-center">
                                    <i data-lucide="folder-open" class="w-8 h-8 text-slate-600"></i>
                                    <span>No hay operaciones en el historial.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="filaNoCoincidencias" class="hidden">
                        <td colspan="2" class="p-8 text-center text-sm text-slate-500">
                            <div class="flex flex-col items-center gap-2 justify-center">
                                <i data-lucide="filter-x" class="w-8 h-8 text-slate-600"></i>
                                <span>No se encontraron operaciones con los filtros aplicados.</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

<script>
    function filtrarHistorial() {
        const operacionSeleccionada = document.getElementById('filtroOperacion').value;
        const idBuscado = document.getElementById('buscarId').value.trim();
        const orden = document.getElementById('ordenarResultado').value;
        
        const cuerpo = document.getElementById('cuerpoTabla');
        const filas = Array.from(cuerpo.getElementsByClassName('item-historial'));
        const filaNoCoincidencias = document.getElementById('filaNoCoincidencias');
        
        let visibles = 0;

        // 1. Fase de Filtrado
        filas.forEach(fila => {
            const id = fila.getAttribute('data-id');
            const simbolo = fila.getAttribute('data-simbolo');
            
            let signoReal = simbolo;
            if(simbolo === 'suma') signoReal = '+';
            if(simbolo === 'resta') signoReal = '-';
            if(simbolo === 'multiplicacion') signoReal = '*';
            if(simbolo === 'division') signoReal = '/';
            if(simbolo === 'modulo') signoReal = '%';

            const coincideOp = (operacionSeleccionada === 'todos' || signoReal === operacionSeleccionada);
            const coincideId = (idBuscado === '' || id === idBuscado);

            if (coincideOp && coincideId) {
                fila.classList.remove('hidden');
                visibles++;
            } else {
                fila.classList.add('hidden');
            }
        });

        // Mostrar alerta si no hay coincidencias
        if (filas.length > 0) {
            if (visibles === 0) {
                filaNoCoincidencias.classList.remove('hidden');
            } else {
                filaNoCoincidencias.classList.add('hidden');
            }
        }

        // 2. Fase de Ordenamiento Dinámico
        filas.sort((a, b) => {
            if (orden === 'id-asc') {
                return parseInt(a.getAttribute('data-id')) - parseInt(b.getAttribute('data-id'));
            } else if (orden === 'id-desc') {
                return parseInt(b.getAttribute('data-id')) - parseInt(a.getAttribute('data-id'));
            } else if (orden === 'mayor-menor') {
                return parseFloat(b.getAttribute('data-resultado')) - parseFloat(a.getAttribute('data-resultado'));
            } else if (orden === 'menor-mayor') {
                return parseFloat(a.getAttribute('data-resultado')) - parseFloat(b.getAttribute('data-resultado'));
            }
            return 0;
        });
        
        // Re-inyectar las filas ordenadas al DOM de manera limpia
        filas.forEach(fila => cuerpo.appendChild(fila));
        cuerpo.appendChild(filaNoCoincidencias);
    }

    // Ejecutar al cargar la página para forzar el orden inicial "id-asc" (1 al resto)
    document.addEventListener("DOMContentLoaded", () => {
        filtrarHistorial();
        lucide.createIcons();
    });
</script>
</body>

</html>
