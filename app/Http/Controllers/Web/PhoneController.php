<?php

namespace App\Http\Controllers\Web;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\Phone;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class PhoneController extends Controller
{
    // Listado con buscador y paginación
    public function index(Request $request)
    {
        $search = $request->input('search'); 

        $phones = Phone::with('category')
            ->when($search, function ($query) use ($search) {
                // Buscar por marca sin importar mayúsculas/minúsculas
                $query->whereRaw('LOWER(phone_brand) LIKE ?', ['%' . strtolower($search) . '%']);
            })
            ->orderBy('id_phone', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Phones/Index', [
            'phones' => $phones,
            'search' => $search,
            'newPhoneId' => session('newPhoneId'),
            'flash' => [
                'success' => session('success'),
                'error' => session('error')
            ]
        ]);
    }

    // Mostrar formulario de creación
    public function create()
    {
        // Obtener todas las categorías activas para el select
        $categories = Category::where('status', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('Phones/Create', [
            'categories' => $categories
        ]);
    }

    // Crear nuevo teléfono
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone_brand' => 'required|string|min:2|max:100',
            'phone_model' => 'required|string|min:2|max:100',
            'phone_price' => 'required|numeric|min:0|max:999999.99',
            'phone_display_size' => 'required|numeric|min:3|max:10',
            'phone_is_smartphone' => 'required|boolean',
            'barcode' => 'required|string|unique:phones,barcode|max:50',
            'fk_category_phone' => 'required|exists:categories,id',
        ]);

        $phone = Phone::create($validated);

        return redirect()->route('phones.index')
            ->with('success', 'Teléfono creado correctamente.')
            ->with('newPhoneId', $phone->id_phone); // Usar id_phone
    }

    // Mostrar detalle de un teléfono con su categoría
    public function show(Phone $phone)
    {
        $phone->load('category');
        
        return Inertia::render('Phones/Show', [
            'phone' => $phone,
            'category' => $phone->category,
        ]);
    }

    // Mostrar formulario de edición
    public function edit(Phone $phone)
    {
        $categories = Category::where('status', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('Phones/Edit', [
            'phone' => $phone,
            'categories' => $categories
        ]);
    }

    // Actualizar teléfono
    public function update(Request $request, Phone $phone)
    {
        $validated = $request->validate([
            'phone_brand' => 'required|string|min:2|max:100',
            'phone_model' => 'required|string|min:2|max:100',
            'phone_price' => 'required|numeric|min:0|max:999999.99',
            'phone_display_size' => 'required|numeric|min:3|max:10',
            'phone_is_smartphone' => 'required|boolean',
            'barcode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('phones', 'barcode')->ignore($phone->id_phone, 'id_phone') // Especificar la columna
            ],
            'fk_category_phone' => 'required|exists:categories,id',
        ]);

        $phone->update($validated);

        if ($request->wantsJson() || $request->header('X-Inertia')) {
            return back()->with('success', 'Teléfono actualizado correctamente.');
        }

        return redirect()->route('phones.index')
            ->with('success', 'Teléfono actualizado correctamente.');
    }

    // Eliminar teléfono
    public function destroy(Phone $phone)
    {
        try {
            $phone->delete();
            
            return back()->with('success', 'Teléfono eliminado correctamente.');
            
        } catch (\Exception $e) {
            Log::error('Error al eliminar teléfono: ' . $e->getMessage());
            return back()->with('error', 'Error al eliminar el teléfono: ' . $e->getMessage());
        }
    }
}