<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function tags() {
        $tags = Tag::all()->sortBy('name');
        return view('/categories/tags', compact('tags'));
    }
    
    public function submitTags(Request $request){
        $request->validate([
            'name' => 'required'
        ]);

        Tag::create([
            'name' => $request->name
        ]);
        return redirect()->route('tags')->with('successMessage', 'Hai creato la tua categoria');
    }

    public function showTags(Tag $tag) {
        
        return view('/categories/show', compact('tag'));
    }
}
