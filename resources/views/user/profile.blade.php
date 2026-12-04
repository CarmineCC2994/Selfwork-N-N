<x-layout title="Catalogo Piante - Botanica Shop">

<div class="container-fluid carinello">
    <div class="row">
        <h2 class="text-white text-color text-center mb-4">Le nostre piante</h2>

        @forelse ($articles as $article)
            <div class="col-12 col-md-4 mb-3">
                <x-card :article="$article" />
            </div>
        @empty
            <div class="col-12 text-center text-white">
                <h3 class="text-white text-color text-center">Non è ancora stata pubblicata nessuna pianta</h3>
                <a href="{{ route('articles.create') }}" class="btn btn-success mt-2">Aggiungi la prima pianta</a>
            </div>
        @endforelse
    </div>
</div>

</x-layout>