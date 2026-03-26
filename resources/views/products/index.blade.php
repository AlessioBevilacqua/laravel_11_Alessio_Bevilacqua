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
                        <x-card :product="$product" />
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