<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;



class ProductsController extends Controller
{
    public function form() {
    return view('products.form');
}
    public function submitForm(ProductRequest $request) {

        $product = Product::create([
            'name' => $request-> name,
            'description' => $request-> description,
            'price' => $request-> price,
            'img' => $request-> file('img')->store('images', 'public')

            ]);
            
        return redirect()->route('index')->with('success', 'Product created successfully!');
    }

    public function productList() {
        $products = Product::all();
        return view('products.index', [ 'products' => $products ]);
    }

    public function productDetail(Product $product) {
        return view('products.detail', compact ('product'));
    }

    public function edit( Product $product) {
        return view('products.edit', compact ('product'));
    }

    public function update(ProductRequest $request, Product $product) {
        $product->update([
            'name' => $request-> name,
            'description' => $request-> description,
            'price' => $request-> price,
        ]);
        if ($request->img) {
            $product->update([
                $product->img = $request-> file('img')->store('images', 'public')
            ]);
        }


        return redirect()->route('index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product) {
        $product->delete();
        return redirect()->route('index')->with('success', 'Product deleted successfully!');
    }
}

