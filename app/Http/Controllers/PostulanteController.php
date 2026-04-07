<?php

namespace App\Http\Controllers;

use App\Models\Postulante;
use Illuminate\Http\Request;

class PostulanteController extends Controller
{
public function index(Request $request)
{
    $query = $request->input('search');
    $filtroEstado = $request->input('estado'); 

    $postulantes = Postulante::with('detalle')
        ->when($query, function ($q) use ($query) {
            $q->where('nombre', 'like', "%{$query}%")
              ->orWhere('puesto', 'like', "%{$query}%");
        })
        ->when($filtroEstado, function ($q) use ($filtroEstado) {
            $q->where('estado', $filtroEstado); 
        })
        ->get();

  
    $total = Postulante::where('estado', 'Postulado')->count();
    $entrevistas = Postulante::where('estado', 'Entrevista')->count();
    $aceptados = Postulante::where('estado', 'Aceptado')->count();

    return view('postulantes.index', compact('postulantes', 'total', 'entrevistas', 'aceptados'));
}

    public function store(Request $request) {
        $request->validate([
            'nombre' => 'required|min:3',
            'email' => 'required|email|unique:postulantes',
            'puesto' => 'required'
        ]);

        Postulante::create($request->all());
        return back()->with('success', 'Postulante registrado con éxito.');
    }

    public function show($id) {
        $postulante = Postulante::with('detalle')->findOrFail($id);
        return view('postulantes.show', compact('postulante'));
    }

    public function edit($id) {
        $postulante = Postulante::findOrFail($id);
        return view('postulantes.edit', compact('postulante'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:postulantes,email,'.$id,
            'puesto' => 'required'
        ]);

        $postulante = Postulante::findOrFail($id);
        $postulante->update($request->all());

        return redirect()->route('postulantes.index')->with('success', 'Datos actualizados correctamente.');
    }

public function updateDetalle(Request $request, $id) {
    
    $request->validate([
        'dni' => 'required|unique:perfil_detalles,dni,' . $id . ',postulante_id',
    ], [
        'dni.unique' => 'Este número de DNI ya está registrado por otro postulante.'
    ]);

    $postulante = Postulante::findOrFail($id);
    
    $postulante->detalle()->updateOrCreate(
        ['postulante_id' => $id], 
        [
            'dni' => $request->dni,
            'direccion' => $request->direccion,
            'estado_civil' => $request->estado_civil,
            'fecha_nacimiento' => $request->fecha_nacimiento ?? now(),
        ]
    );

    return back()->with('success', 'Perfil actualizado con éxito.');
}

    public function updateEstado(Request $request, $id) {
        $postulante = Postulante::findOrFail($id);
        $postulante->estado = $request->estado;
        $postulante->save();
        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy($id) {
        Postulante::findOrFail($id)->delete();
        return back()->with('success', 'Registro eliminado.');
    }

public function exportarExcel()
{
    $fileName = 'reporte_postulantes_' . date('Y-m-d') . '.xls'; 
    $postulantes = Postulante::with('detalle')->get();

    $headers = [
        "Content-Type" => "application/vnd.ms-excel; charset=utf-8",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Expires" => "0",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Pragma" => "public"
    ];

    $callback = function() use($postulantes) {
        $file = fopen('php://output', 'w');
//pal css y que se vea bonito 
        echo "
        <style>
            .header { background-color: #f97316; color: white; font-weight: bold; }
            td, th { border: 1px solid #000000; text-align: left; }
        </style>
        <table>
            <thead>
                <tr>
                    <th class='header'>Nombre</th>
                    <th class='header'>Email</th>
                    <th class='header'>Puesto</th>
                    <th class='header'>Estado</th>
                    <th class='header'>DNI</th>
                    <th class='header'>Direccion</th>
                    <th class='header'>Fecha Registro</th>
                </tr>
            </thead>
            <tbody>";

        foreach ($postulantes as $p) {
            echo "<tr>
                <td>{$p->nombre}</td>
                <td>{$p->email}</td>
                <td>{$p->puesto}</td>
                <td>{$p->estado}</td>
                <td>" . ($p->detalle->dni ?? 'N/A') . "</td>
                <td>" . ($p->detalle->direccion ?? 'N/A') . "</td>
                <td>{$p->created_at->format('d/m/Y')}</td>
            </tr>";
        }

        echo "</tbody></table>";
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}