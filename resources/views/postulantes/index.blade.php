<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Postulantes - DevDatep</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 md:p-10 font-sans text-gray-900">
    <div class="max-w-[1600px] mx-auto">
        
        <div class="bg-white p-8 rounded-none border border-gray-200 shadow-sm mb-10">
            <h2 class="text-xl font-black mb-6 text-gray-800 uppercase tracking-widest border-b pb-3">Registrar Nuevo Postulante</h2>
            <form action="{{ route('postulantes.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @csrf
                <input type="text" name="nombre" placeholder="Nombre completo" class="border border-gray-300 p-3 rounded-none focus:ring-1 focus:ring-gray-400 outline-none text-sm" required>
                <input type="email" name="email" placeholder="Correo electrónico" class="border border-gray-300 p-3 rounded-none focus:ring-1 focus:ring-gray-400 outline-none text-sm" required>
                <input type="text" name="puesto" placeholder="Puesto " class="border border-gray-300 p-3 rounded-none focus:ring-1 focus:ring-gray-400 outline-none text-sm" required>
                <button type="submit" class="bg-gray-800 text-white px-6 py-3 rounded-none font-bold hover:bg-black transition uppercase text-xs tracking-widest">Registrar</button>
            </form>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 items-start">
            
            <div class="flex-1 w-full">
                
                <div class="flex flex-col md:flex-row gap-4 mb-6 items-center justify-between">
                    <form action="{{ route('postulantes.index') }}" method="GET" class="flex-1 flex gap-2 w-full">
                        <input type="text" name="search" placeholder="Buscar por nombre o puesto..." 
                               class="flex-1 border border-gray-300 p-3 rounded-none focus:ring-1 focus:ring-gray-400 outline-none text-sm" value="{{ request('search') }}">
                        <button type="submit" class="bg-gray-800 text-white px-6 py-3 rounded-none font-bold hover:bg-black transition text-xs uppercase tracking-widest">Buscar</button>
                    </form>
                    
                    <a href="{{ route('postulantes.exportar') }}" class="bg-emerald-700 text-white px-6 py-3 rounded-none font-bold hover:bg-emerald-900 transition text-xs uppercase tracking-widest flex items-center gap-2">
                        Descargar Excel
                    </a>
                </div>

                <div class="flex flex-wrap gap-2 mb-6 items-center border-b pb-4">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mr-3">Filtrar tabla:</span>
                    
                    <a href="{{ route('postulantes.index') }}" class="px-4 py-1.5 rounded-none text-[10px] font-bold border transition uppercase tracking-widest {{ !request('estado') ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-100' }}">Todos</a>
                    <a href="{{ route('postulantes.index', ['estado' => 'Postulado', 'search' => request('search')]) }}" class="px-4 py-1.5 rounded-none text-[10px] font-bold border transition uppercase tracking-widest {{ request('estado') == 'Postulado' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-blue-700 border-gray-300 hover:bg-blue-50' }}">Postulados</a>
                    <a href="{{ route('postulantes.index', ['estado' => 'Entrevista', 'search' => request('search')]) }}" class="px-4 py-1.5 rounded-none text-[10px] font-bold border transition uppercase tracking-widest {{ request('estado') == 'Entrevista' ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-amber-700 border-gray-300 hover:bg-amber-50' }}">Entrevistas</a>
                    <a href="{{ route('postulantes.index', ['estado' => 'Aceptado', 'search' => request('search')]) }}" class="px-4 py-1.5 rounded-none text-[10px] font-bold border transition uppercase tracking-widest {{ request('estado') == 'Aceptado' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-emerald-700 border-gray-300 hover:bg-emerald-50' }}">Contratados</a>
                </div>

                <div class="bg-white rounded-none border border-gray-200 shadow-sm overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800 text-white text-[10px] uppercase tracking-widest">
                                <th class="p-4 border-b border-gray-700">Nombre / Email</th>
                                <th class="p-4 border-b border-gray-700">Puesto</th>
                                <th class="p-4 border-b border-gray-700 text-center">DNI</th>
                                <th class="p-4 border-b border-gray-700 text-center">Estado</th>
                                <th class="p-4 border-b border-gray-700 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs">
                            @foreach($postulantes as $p)
                            <tr class="hover:bg-gray-50 border-b border-gray-200 transition">
                                <td class="p-4">
                                    <div class="font-bold text-gray-900 uppercase tracking-tighter text-sm">{{ $p->nombre }}</div>
                                    <div class="text-[10px] text-gray-400 font-mono">{{ $p->email }}</div>
                                </td>
                                <td class="p-4 text-gray-600 font-medium uppercase tracking-tighter">{{ $p->puesto }}</td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-1 bg-gray-100 border border-gray-200 text-[10px] font-mono text-gray-600">
                                        {{ $p->detalle->dni ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('postulantes.updateEstado', $p->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <select name="estado" onchange="this.form.submit()" class="text-[10px] border border-gray-300 rounded-none px-2 py-1 bg-white focus:ring-1 focus:ring-gray-400 outline-none uppercase font-bold">
                                            <option value="Postulado" {{ $p->estado == 'Postulado' ? 'selected' : '' }}>Postulado</option>
                                            <option value="Entrevista" {{ $p->estado == 'Entrevista' ? 'selected' : '' }}>Entrevista</option>
                                            <option value="Aceptado" {{ $p->estado == 'Aceptado' ? 'selected' : '' }}>Aceptado</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="p-4">
                                    <div class="flex justify-center gap-4 text-[10px] font-bold uppercase tracking-widest">
                                        <a href="{{ route('postulantes.show', $p->id) }}" class="text-gray-500 hover:text-black hover:underline">Ficha</a>
                                        <a href="{{ route('postulantes.edit', $p->id) }}" class="text-gray-500 hover:text-black hover:underline">Editar</a>
                                        <form action="{{ route('postulantes.destroy', $p->id) }}" method="POST" onsubmit="return confirm('¿Eliminar registro?')">
                                            @csrf @method('DELETE')
                                            <button class="text-gray-500 hover:text-red-700 hover:underline">BORRAR</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="w-full lg:w-80 space-y-4">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Datooos</h3>
                
                <div class="bg-blue-600 text-white p-6 rounded-none border-l-8 border-blue-900 shadow-md">
                    <h4 class="text-[10px] font-bold uppercase tracking-widest opacity-80">Nuevas Postulaciones</h4>
                    <p class="text-5xl font-black mt-2 tracking-tighter">{{ $total }}</p>
                </div>

                <div class="bg-amber-500 text-white p-6 rounded-none border-l-8 border-amber-800 shadow-md">
                    <h4 class="text-[10px] font-bold uppercase tracking-widest opacity-80">En Fase de Entrevista</h4>
                    <p class="text-5xl font-black mt-2 tracking-tighter">{{ $entrevistas }}</p>
                </div>

                <div class="bg-emerald-600 text-white p-6 rounded-none border-l-8 border-emerald-900 shadow-md">
                    <h4 class="text-[10px] font-bold uppercase tracking-widest opacity-80">Candidatos Contratados</h4>
                    <p class="text-5xl font-black mt-2 tracking-tighter">{{ $aceptados }}</p>
                </div>
                
                <div class="p-6 bg-gray-200 text-gray-500 text-[9px] uppercase font-bold tracking-widest leading-relaxed">
                    Simulador de reclutamiento<br>
                    CRUD y gestion de postulantes<br>
                    proyecto!
                </div>
            </div>
        </div>
    </div>
</body>
</html>