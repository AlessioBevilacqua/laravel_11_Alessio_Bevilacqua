<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class ProductsController extends Controller
{
    public function __construct() {
        $this->middleware('auth')->except('index');
    }

    public function form() {
        return view('products.form');
    }

    public function submitForm(ProductRequest $request) {

        $product = Product::create([
            'name' => $request-> name,
            'description' => $request-> description,
            'price' => $request-> price,
            'img' => $request-> file('img')->store('images', 'public'),
            'user_id' => Auth::user()->id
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
        if($product->user_id == Auth::id()){
            return view('products.edit', compact ('product'));
        }else{
            return redirect()->route('welcome')->with('errorMessage', 'Accesso non consentito a questa pagina');
        }
    }

    public function update(ProductRequest $request, Product $product) {
        if($product->user_id == Auth::id()){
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
        }else{
            return redirect()->route('welcome')->with('errorMessage', 'Accesso non consentito a questa pagina');
        }
    }

    public function destroy(Product $product) {
        if($product->user_id == Auth::id()){
            $product->delete();
            return redirect()->route('index')->with('success', 'Product deleted successfully!');
        }else{
            return redirect()->route('welcome')->with('errorMessage', 'Accesso non consentito a questa pagina');
        }
    }
}

