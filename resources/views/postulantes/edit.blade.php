<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Datos de {{ $postulante->nombre }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10 font-sans text-gray-900">

    <div class="max-w-2xl mx-auto bg-white p-10 rounded-none border border-gray-200 shadow-sm">
        <h1 class="text-2xl font-extrabold mb-8 text-gray-800 border-b pb-4 uppercase tracking-wider">
            Editar Registro: {{ $postulante->nombre }}
        </h1>

        <form action="{{ route('postulantes.update', $postulante->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-600">Nombre Completo</label>
                <input type="text" name="nombre" value="{{ $postulante->nombre }}" 
                       class="w-full border border-gray-300 p-3 rounded-none focus:ring-1 focus:ring-gray-400 outline-none font-medium" required>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-600">Correo Electrónico</label>
                <input type="email" name="email" value="{{ $postulante->email }}" 
                       class="w-full border border-gray-300 p-3 rounded-none focus:ring-1 focus:ring-gray-400 outline-none font-medium" required>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-600">Puesto Designado</label>
                <input type="text" name="puesto" value="{{ $postulante->puesto }}" 
                       class="w-full border border-gray-300 p-3 rounded-none focus:ring-1 focus:ring-gray-400 outline-none font-medium" required>
            </div>

            <div class="flex gap-4 pt-6 border-t border-gray-100 mt-8">
                <button type="submit" 
                        class="bg-gray-800 text-white px-8 py-3 rounded-none font-bold hover:bg-black transition text-sm uppercase tracking-widest flex-1">
                    Guardar Cambios
                </button>
                
                <a href="{{ route('postulantes.index') }}" 
                   class="bg-gray-200 text-gray-700 px-8 py-3 rounded-none font-bold hover:bg-gray-300 transition text-sm uppercase tracking-widest text-center flex-1">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

</body>
</html>