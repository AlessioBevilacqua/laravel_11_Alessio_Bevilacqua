<x-layout>
    <div class="container my-5">
        <div class="row my-5">
            <div class="col-12">
                <h2 class="my-5">
                    Profilo di {{ Auth::user()->name }}
                </h2>
                
                @forelse (Auth::user()->products as $product)
                <div class="col-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            @if($product->img)
                            <img src="{{ Storage::url($product->img) }}" class="card-img-top mb-3" alt="{{ $product->name }}">
                            @endif
                            
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ $product->description }}</p>
                            <p class="card-text"><strong>Price: </strong>${{ number_format($product->price, 2) }}</p>
                            <p>Prodotto pubblicato da <strong>{{ $product->user->name }}</strong></p>
                            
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
                <h3>Non hai pubblicato nessun prodotto</h3>
                @endforelse
                
            </div>
        </div>
    </div> 
</x-layout>