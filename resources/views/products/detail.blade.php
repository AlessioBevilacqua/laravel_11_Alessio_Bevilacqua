<x-layout>
    <div class="container mt-5 text-center">
        <div class="row">
            <div class="col">
                <h1 class="display-1 my-5">Product Detail</h1>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <x-card :product="$product" />
                    </div>
                </div>
            </div>
        </div>
    </div>  
</x-layout>