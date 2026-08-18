<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    /**
     * Mostrar todos los elementos del menú.
     */
    public function index()
    {
        $menuItems = MenuItem::all();

        return response()->json($menuItems);
    }

    /**
     * Crear un nuevo elemento del menú.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'available' => 'boolean',
        ]);

        $menuItem = MenuItem::create($validated);

        return response()->json($menuItem, 201);
    }

    /**
     * Mostrar un elemento específico.
     */
    public function show(string $id)
    {
        $menuItem = MenuItem::findOrFail($id);

        return response()->json($menuItem);
    }

    /**
     * Actualizar un elemento del menú.
     */
    public function update(Request $request, string $id)
    {
        $menuItem = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'category' => 'sometimes|required|string|max:255',
            'available' => 'boolean',
        ]);

        $menuItem->update($validated);

        return response()->json($menuItem);
    }

    /**
     * Eliminar un elemento del menú.
     */
    public function destroy(string $id)
    {
        $menuItem = MenuItem::findOrFail($id);

        $menuItem->delete();

        return response()->json([
            'message' => 'Elemento del menú eliminado correctamente.'
        ]);
    }

    /**
     * Mostrar elementos por categoría.
     */
    public function byCategory(string $category)
    {
        $menuItems = MenuItem::where('category', $category)->get();

        return response()->json($menuItems);
    }
}