<?php

namespace App\Http\Controllers;

use App\Models\TipoReceta;
use Illuminate\Http\Request;

class TipoRecetaController extends Controller
{
    /**
     * Mostrar todos los tipos
     */
    public function index()
    {
        $tipos = TipoReceta::all();
        return view('tipos.index', compact('tipos'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('tipos.create');
    }

    /**
     * Guardar nuevo tipo
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        TipoReceta::create([
            'nombre' => $request->nombre
        ]);

        return redirect()->route('tipos.index')
                         ->with('success', 'Tipo creado correctamente');
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(TipoReceta $tipo)
    {
        return view('tipos.edit', compact('tipo'));
    }

    /**
     * Actualizar tipo
     */
    public function update(Request $request, TipoReceta $tipo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $tipo->update([
            'nombre' => $request->nombre
        ]);

        return redirect()->route('tipos.index')
                         ->with('success', 'Tipo actualizado correctamente');
    }

    /**
     * Eliminar tipo
     */
    public function destroy(TipoReceta $tipo)
    {
        $tipo->delete();

        return redirect()->route('tipos.index')
                         ->with('success', 'Tipo eliminado correctamente');
    }
}
