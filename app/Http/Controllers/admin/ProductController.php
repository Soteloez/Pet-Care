<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ==========================
    // LISTAR PRODUCTOS
    // ==========================
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    // ==========================
    // FORMULARIO CREAR
    // ==========================
    public function create()
    {
        return view('admin.products.create');
    }

    // ==========================
    // GUARDAR NUEVO PRODUCTO
    // ==========================
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'sale_price'    => 'nullable|numeric|min:0', // ⭐ opcional
            'stock'         => 'required|integer|min:0',

            'main_category' => 'required|string',
            'animal'        => 'nullable|string',
            'edad'          => 'nullable|string',
            'peso'          => 'nullable|string',
            'size'          => 'nullable|string',

            'image'         => 'nullable|image|max:2048',
        ]);

        // IMAGEN
        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto creado correctamente.');
    }

    // ==========================
    // FORMULARIO EDITAR
    // ==========================
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // ==========================
    // ACTUALIZAR PRODUCTO
    // ==========================
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'sale_price'    => 'nullable|numeric|min:0', // ⭐ opcional
            'stock'         => 'required|integer|min:0',

            'main_category' => 'required|string',
            'animal'        => 'nullable|string',
            'edad'          => 'nullable|string',
            'peso'          => 'nullable|string',
            'size'          => 'nullable|string',

            'image'         => 'nullable|image|max:2048',
        ]);

        // Nueva imagen
        if ($request->hasFile('image')) {
            if ($product->image_url && Storage::disk('public')->exists($product->image_url)) {
                Storage::disk('public')->delete($product->image_url);
            }

            $data['image_url'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // ==========================
    // ELIMINAR PRODUCTO
    // ==========================
    public function destroy(Product $product)
    {
        if ($product->image_url && Storage::disk('public')->exists($product->image_url)) {
            Storage::disk('public')->delete($product->image_url);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
