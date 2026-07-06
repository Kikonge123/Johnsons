<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    
    public function displayadmin()
    {
        $products = Product::orderBy('id', 'asc')->get();

        return view('admin.home', compact('products'));
    }


    public function addProduct(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($validatedData);

        return redirect()->route('admin.home')
                         ->with('success', 'Product added successfully!');
    }

    // Show product in edit page
    public function edit($id)
    {
        $product = Product::findOrFail($id);
       $products = Product::orderBy('id', 'asc')->get();

        return view('admin.home', compact('product', 'products'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validatedData);

        return redirect()->route('admin.home')
                         ->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.home')
                         ->with('success', 'Product deleted successfully!');
    }
}
