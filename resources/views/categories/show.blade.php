<x-layout>
    <div class="container mt-5 text-center">
        <div class="row">
            <div class="col">
                <h1 class="display-1 my-5">{{$tag->name}}</h1>
            </div>
        </div>
        <div class="row justify-content-center">
            @forelse ($tag->products as $product)
                <div class="col-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <x-card :product="$product" />
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 col-md-8">
                    <p>Nessun prodotto collegato a questa catgoria</p>
                </div>
            @endforelse

        </div>
    </div>
</x-layout>
