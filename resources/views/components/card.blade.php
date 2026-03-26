 @if($product->img)
    <img src="{{ Storage::url($product->img) }}" class="card-img-top mb-3" alt="{{ $product->name }}">
 @endif
    <h5 class="card-title">{{ $product->name }}</h5>
    <p class="card-text">{{ $product->description }}</p>
    <p class="card-text"><strong>Price: </strong>${{ number_format($product->price, 2) }}</p>
    <p>Prodotto pubblicato da <strong>{{$product->user->name}}</strong></p>
    <div class="d-flex">
        @forelse ($product->tags as $tag)
            <a href="{{route('show', compact('tag'))}}">
                <span class="my-2 badge text-bg-secondary">{{$tag->name}}</span>
            </a>
        @empty
        @endforelse
    </div>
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