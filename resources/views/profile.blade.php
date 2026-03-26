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
                            <x-card :product="$product" />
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