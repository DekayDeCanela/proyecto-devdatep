<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de {{ $postulante->nombre }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head>
<body class="bg-gray-100 p-8 font-sans text-gray-900">

    <div class="max-w-5xl mx-auto">
        <a href="{{ route('postulantes.index') }}" class="inline-flex items-center text-gray-700 hover:text-black mb-8 transition font-bold uppercase text-xs tracking-wider">
            &larr; Volver al listado central
        </a>

        <div class="bg-white rounded-none border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-gray-800 p-10 text-white rounded-none border-b-4 border-gray-950">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="text-center md:text-left flex-1">
                        <h1 class="text-4xl font-extrabold tracking-tight">{{ $postulante->nombre }}</h1>
                        
                        <p class="text-gray-300 flex items-center justify-center md:justify-start mt-2 text-xl font-medium">
                            {{ $postulante->puesto }}
                        </p>
                        
                        <span class="inline-block mt-4 px-5 py-2 rounded-none bg-white/10 text-xs font-bold uppercase tracking-wider border border-white/20">
                            Estado: {{ $postulante->estado }}
                        </span>
                    </div>
                </div>
            </div>

            <form action="{{ route('postulantes.updateDetalle', $postulante->id) }}" method="POST" class="p-10 grid grid-cols-1 md:grid-cols-2 gap-10">
                @csrf
                @method('PUT')
                
                <div class="space-y-8">
                    <h2 class="text-xs font-extrabold text-gray-500 uppercase tracking-widest border-b pb-3">
                        Datos de Contacto
                    </h2>
                    <div class="bg-white p-5 rounded-none border border-gray-200 shadow-inner">
                        <label class="block text-xs text-gray-600 font-bold uppercase tracking-wider mb-2">Dirección Residencial Actual</label>
                        <input type="text" name="direccion" value="{{ $postulante->detalle->direccion ?? '' }}" class="w-full bg-transparent border-b border-gray-300 focus:border-gray-900 outline-none text-gray-950 font-medium py-1.5 text-sm" placeholder="Ingresar dirección completa">
                    </div>
                    <div class="bg-white p-5 rounded-none border border-gray-200 shadow-inner">
                        <label class="block text-xs text-gray-600 font-bold uppercase tracking-wider mb-2">Correo Electrónico de Contacto</label>
                        <p class="text-gray-800 font-medium py-1.5 text-sm font-mono border-b border-gray-100">{{ $postulante->email }}</p>
                    </div>
                </div>

                <div class="space-y-8">
                    <h2 class="text-xs font-extrabold text-gray-500 uppercase tracking-widest border-b pb-3">
                        Información Detallada y Legal
                    </h2>
                    <div class="grid grid-cols-2 gap-5">
                        <div class="bg-white p-5 rounded-none border border-gray-200 shadow-inner">
                            <label class="block text-xs text-gray-600 font-bold uppercase tracking-wider mb-2">DNI / Documento</label>
                            <input type="text" name="dni" value="{{ $postulante->detalle->dni ?? '' }}" class="w-full bg-transparent border-b border-gray-300 focus:border-gray-900 outline-none text-gray-950 font-medium py-1.5 text-sm" placeholder="Número">
                        </div>
                        <div class="bg-slate-50 p-4 rounded-none border border-slate-100">
                            <label class="block text-xs text-slate-500">Estado Civil</label>
                            <select name="estado_civil" class="w-full bg-transparent border-b border-slate-200 focus:border-blue-500 outline-none text-slate-800 font-medium">
                                <option value="Soltero" {{ ($postulante->detalle->estado_civil ?? '') == 'Soltero' ? 'selected' : '' }}>Soltero</option>
                                <option value="Casado" {{ ($postulante->detalle->estado_civil ?? '') == 'Casado' ? 'selected' : '' }}>Casado</option>
                            </select>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-none border border-gray-200 shadow-inner">
                        <label class="block text-xs text-gray-600 font-bold uppercase tracking-wider mb-2">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="{{ $postulante->detalle->fecha_nacimiento ?? '' }}" class="w-full bg-transparent border-b border-gray-300 focus:border-gray-900 outline-none text-gray-950 font-medium py-1.5 text-sm">
                    </div>
                </div>

                <div class="col-span-full text-right border-t border-gray-100 pt-8 mt-4">
                    <button type="submit" class="bg-gray-800 text-white px-8 py-3 rounded-none font-bold hover:bg-black transition text-sm uppercase tracking-wider">
                        Actualizar Registro de Postulante
                    </button>
                </div>
            </form>

            <div class="bg-gray-50 border-t border-gray-100 p-6 flex justify-between items-center text-xs text-gray-500 font-medium uppercase tracking-wider">
                <p>ID de Registro: #{{ $postulante->id }}</p>
                <p>Fecha de Ingreso: {{ $postulante->created_at->format('Y-m-d') }}</p>
            </div>
        </div>
    </div>

</body>
</html>