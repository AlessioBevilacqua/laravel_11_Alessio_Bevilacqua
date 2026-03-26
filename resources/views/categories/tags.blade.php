<x-layout>
    <div class="container my-5 text-center ">
        <div class="row align-items-center flex-column">
            <div class="col">
                <h1 class="display-3">Categorie</h1>
            </div>

            <x-success />
            <x-error />

                <form class="col-6" method="POST" action="{{route('submit-tags')}}">
                    @csrf
                    <div class="mb-3 my-5">
                        <label for="name" class="form-label">Inserisci nuova categoria</label>
                        <input type="text" name="name" class="form-control" id="name" aria-describedby="nameHelp" value="{{ old('name') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
        
        <div class="row text-center align-items-center flex-column">
            <h2 class="my-4">
                Esplora per categoria
            </h2>
            @foreach ($tags as $tag)
                <div>
                    <a href="{{route('show', compact('tag'))}}">
                        <div class="btn btn-secondary mt-1">
                            <h4>{{$tag->name}}</h4>
                        </div>
                    </a>
                </div>
            @endforeach
    </div>
</x-layout>