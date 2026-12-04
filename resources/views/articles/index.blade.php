<x-layout title="Tutte le piante">
    <div class="container py-5 carinello">
        <div class="text-center mb-4">
            <h1 class="display-5 fw-bold text-white">Le nostre piante:</h1>
            <div class="d-flex justify-content-center gap-2 mt-2">
                <a href="{{ route('articles.create') }}" class="btn btn-success btn-sm">
                    + Aggiungi pianta
                </a>
                <a href="{{ route('tags.create') }}" class="btn btn-outline-light btn-sm">
                    + Nuovo tag
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="row justify-content-center g-4">
            @forelse ($articles as $article)
                <div class="col-auto">
                    <x-card :article="$article" />
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-light d-inline-block">
                        Nessuna pianta presente nel catalogo al momento.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>