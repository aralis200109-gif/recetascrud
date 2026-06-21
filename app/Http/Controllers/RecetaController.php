<?php

namespace App\Http\Controllers;

use App\Models\Receta;
use App\Models\TipoReceta;
use Illuminate\Http\Request;

class RecetaController extends Controller
{
    /**
     * Mostrar todas las recetas
     */
    public function index()
    {
        $tipos = TipoReceta::all();
        $selectedTipos = array_filter((array) request()->query('tipos', []));
        $search = request()->query('search', '');
        $createdDate = request()->query('created_date', now()->format('Y-m-d'));

        $recetasQuery = Receta::with('tipo');

        if (!empty($search)) {
            $recetasQuery->where(function ($query) use ($search) {
                $query->where('nombre', 'like', "%{$search}%")
                      ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        if (!empty($selectedTipos)) {
            $recetasQuery->whereIn('tipo_id', $selectedTipos);
        }

        if (!empty($createdDate)) {
            $recetasQuery->whereDate('created_at', $createdDate);
        }

        $recetas = $recetasQuery->get();
        return view('recetas.index', compact('recetas', 'tipos', 'selectedTipos', 'search', 'createdDate'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $tipos = TipoReceta::all();
        return view('recetas.create', compact('tipos'));
    }

    /**
     * Guardar nueva receta
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tipo_id' => 'required|exists:tipo_recetas,id',
        ]);

        Receta::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'tipo_id' => $request->tipo_id,
        ]);

        return redirect()->route('recetas.index')
                         ->with('success', 'Receta creada correctamente');
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Receta $receta)
    {
        $tipos = TipoReceta::all();
        return view('recetas.edit', compact('receta', 'tipos'));
    }

    /**
     * Actualizar receta
     */
    public function update(Request $request, Receta $receta)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tipo_id' => 'required|exists:tipo_recetas,id',
        ]);

        $receta->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'tipo_id' => $request->tipo_id,
        ]);

        return redirect()->route('recetas.index')
                         ->with('success', 'Receta actualizada correctamente');
    }

    /**
     * Eliminar receta
     */
    public function destroy(Receta $receta)
    {
        $receta->delete();

        return redirect()->route('recetas.index')
                         ->with('success', 'Receta eliminada correctamente');
    }
}
