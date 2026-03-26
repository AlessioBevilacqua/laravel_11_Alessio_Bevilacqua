<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductsController extends Controller
{
    public function __construct() {
        $this->middleware('auth')->except('index');
    }

    public function form() {
        $tags = Tag::all();
        return view('products.form', compact('tags'));
    }

    public function submitForm(ProductRequest $request) {

        $product = Product::create([
            'name' => $request-> name,
            'description' => $request-> description,
            'price' => $request-> price,
            'img' => $request-> file('img')->store('images', 'public'),
            'user_id' => Auth::user()->id
        ]);

        $product->tags()->attach($request->tags);
            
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
        $tags = Tag::all();

        if($product->user_id == Auth::id()){
            return view('products.edit', compact ('product','tags'));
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

            $product->tags()->sync($request->tags);



            return redirect()->route('index')->with('success', 'Product updated successfully!');
        }else{
            return redirect()->route('welcome')->with('errorMessage', 'Accesso non consentito a questa pagina');
        }
    }

    public function destroy(Product $product) {
        $product->tags()->detach();

        if($product->user_id == Auth::id()){
            $product->delete();
            return redirect()->route('index')->with('success', 'Product deleted successfully!');
        }else{
            return redirect()->route('welcome')->with('errorMessage', 'Accesso non consentito a questa pagina');
        }
    }
}

