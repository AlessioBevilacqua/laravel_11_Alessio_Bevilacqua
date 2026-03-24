<x-layout>
    <div class="container mt-5 text-center">
        <div class="row">
            <div class="col">
                <h1 class="display-1 my-5">Products</h1>
            </div>
        </div>
        
        <x-success />
        
        <div class="row">
            
            @forelse($products as $product)
            <div class="col-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        @if($product->img)
                        <img src="{{ Storage::url($product->img) }}" class="card-img-top mb-3" alt="{{ $product->name }}">
                        @endif
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ $product->description }}</p>
                        <p class="card-text"><strong>Price: </strong>${{ number_format($product->price, 2) }}</p>
                        <p>Prodotto pubblicato da <strong>{{$product->user->name}}</strong></p>
                        <a href="{{ route('detail', compact('product')) }}" class="btn btn-primary">Dettagli prodotto</a>
                        
                        @auth
                            @if ($product->user_id == Auth::id())
                                <a href="{{ route('edit', compact('product')) }}" class="btn btn-secondary">Modifica prodotto</a>
                                <form action="{{ route('delete', compact('product')) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Sei sicuro di voler eliminare questo prodotto?')">Elimina prodotto</button>
                                </form>
                            @endif
                        @endauth
                        
                    </div>
                </div>
            </div>
            @empty
            <div class="col">
                <p class="lead">Nessun prodotto ancora registrato.</p>
            </div>
            @endforelse
            
        </div>
    </div>
</x-layout>