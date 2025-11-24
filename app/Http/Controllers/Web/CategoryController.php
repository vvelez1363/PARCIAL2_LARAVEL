<?php

namespace App\Http\Controllers\Web;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search'); 

        // withCount('phones') carga automáticamente el conteo de teléfonos
        // Este conteo estará disponible como $category->phones_count
        $categories = Category::withCount('phones') 
            ->when($search, function ($query) use ($search) {
                // Filtrado desde el BACKEND usando WHERE LIKE
                // Esto es más eficiente que filtrar en el frontend
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
            'search' => $search,
            'newCategoryId' => session('newCategoryId'),
            'flash' => [
                'success' => session('success'),
                'error' => session('error')
            ]
        ]);
    }

    // Mostrar formulario de creación
    public function create()
    {
        return Inertia::render('Categories/Create');
    }

    // Crear nueva categoría
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:50|unique:categories,name',
            'description' => 'nullable|string|max:200',
            'level' => 'required|integer|between:1,5',
            'status' => 'required|boolean',
        ]);

        $category = Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Categoría creada correctamente.')
            ->with('newCategoryId', $category->id); 
    }

    // Mostrar una categoría específica con sus teléfonos relacionados
    public function show(Category $category)
    {
        // Cargar la relación de teléfonos con paginación
        $category->load(['phones' => function($query) {
            $query->orderBy('created_at', 'desc');
        }]);
        
        // También obtener el conteo de teléfonos
        $category->loadCount('phones');
        
        return Inertia::render('Categories/Show', [
            'category' => $category,
            'phones' => $category->phones, // Teléfonos relacionados
        ]);
    }

    // Mostrar formulario de edición
    public function edit(Category $category)
    {
        return Inertia::render('Categories/Edit', [
            'category' => $category,
        ]);
    }

    // Actualizar categoría
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'name')->ignore($category->id)
            ],
            'description' => 'nullable|string|max:200',
            'level' => 'required|integer|between:1,5',
            'status' => 'required|boolean',
        ]);

        $category->update($validated);

        // Si es una petición AJAX/Inertia desde el modal, no redirigir completamente
        if ($request->wantsJson() || $request->header('X-Inertia')) {
            return back()->with('success', 'Categoría actualizada correctamente.');
        }

        return redirect()->route('categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    // Eliminar categoría 
    public function destroy(Category $category)
    {
        try {
            // Verificar si tiene teléfonos asociados
            if ($category->phones()->count() > 0) {
                return back()->with('error', 'No se puede eliminar la categoría porque tiene teléfonos asociados.');
            }

            $category->delete();
            
            return back()->with('success', 'Categoría eliminada correctamente.');
            
        } catch (\Exception $e) {
            Log::error('Error al eliminar categoría: ' . $e->getMessage());
            return back()->with('error', 'Error al eliminar la categoría: ' . $e->getMessage());
        }
    }
}