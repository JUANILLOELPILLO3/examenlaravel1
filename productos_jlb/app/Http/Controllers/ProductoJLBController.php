<?php

namespace App\Http\Controllers;

use App\Models\ProductoJLB;
use Illuminate\Http\Request;

class ProductoJLBController extends Controller
{
    public function index()
    {
        $productos = ProductoJLB::all();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer'
        ]);

        ProductoJLB::create($request->all());

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado correctamente');
    }

    public function edit(ProductoJLB $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, ProductoJLB $producto)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer'
        ]);

        $producto->update($request->all());

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente');
    }

    public function destroy(ProductoJLB $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente');
    }
}
