<?php

namespace App\Http\Controllers;

use App\Models\Phone;
use App\Http\Requests\UpdatePhoneRequest;
use App\Http\Requests\PhoneRequest;
use Illuminate\Http\Request;

class PhoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager loading: traer también la categoría de cada teléfono
        return Phone::with('category')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PhoneRequest $request)
    {
        $phone = new Phone();
        $phone->phone_brand = $request->input('phone_brand');
        $phone->phone_model = $request->input('phone_model');
        $phone->phone_price = $request->input('phone_price');
        $phone->phone_display_size = $request->input('phone_display_size');
        $phone->phone_is_smartphone = $request->input('phone_is_smartphone');
        $phone->barcode = $request->input('barcode');
        $phone->fk_category_phone = $request->input('fk_category_phone');
        $phone->save();

        // Cargar la categoría relacionada antes de devolver
        $phone->load('category');

        return response()->json($phone, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Phone $phone)
    {
        // Lazy loading: cargar la categoría solo cuando se necesita
        $phone->load('category');

        return response()->json($phone);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePhoneRequest $request, Phone $phone)
    {
        $phone->update($request->validated());

        // Cargar la categoría relacionada después de actualizar
        $phone->load('category');

        return response()->json(['success' => true, 'phone' => $phone]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Phone $phone)
    {
        if ($phone->delete()) {
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
}