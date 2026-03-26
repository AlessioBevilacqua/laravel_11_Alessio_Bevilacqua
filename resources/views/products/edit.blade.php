<x-layout>
    <div class="container my-5 text-center ">
        <div class="row align-items-center flex-column">
            
            <div class="col">
                <h1 class="display-1 my-5">Edit Product</h1>
            </div>
            
            <x-error />
            
            <form class="col-6" action="{{ route('update', compact('product')) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" id="name" aria-describedby="nameHelp" value="{{ $product->name }}">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="3">{{ $product->description }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" id="price" step="0.01" min="0" value="{{ $product->price }}">
                </div>
                <div class="mb-3">
                    <label for="img" class="form-label">Image</label>
                    <input type="file" name="img" class="form-control" id="img">
                </div>
                <div class="mb-3">
                    @foreach ($tags as $tag)
                        <input type="checkbox" id="{{'tagCheck' . $tag->id}}" name="tags[]" value="{{$tag->id}} @if ($product->tags->contains($tag)) checked @endif">
                        <label for="{{'tagCheck' . $tag->id}}">{{$tag->name}}</label>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</x-layout>

