<x-layout>
    <x-slot name="title">Info Botanica Shop</x-slot>

    <div class="container my-5">
        <div class="p-4 bg-light rounded border border-success-subtle shadow-sm">
            <h1 class="text-success-emphasis mb-3">
                <i class="bi bi-flower1 me-2"></i>Botanica Shop
            </h1>
            <p class="mb-2"><strong>Catalogo:</strong> Piante da interno, esterno, categorie e tag</p>
            <p class="mb-4"><strong>Contatti:</strong> info@botanicashop.it</p>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('articles.index') }}" class="btn btn-success">
                    Vai alle piante
                </a>
                <a href="{{ route('articles.create') }}" class="btn btn-outline-success">
                    + Aggiungi pianta
                </a>
                <a href="{{ route('tags.create') }}" class="btn btn-outline-secondary">
                    + Nuovo tag
                </a>
            </div>
        </div>
    </div>
</x-layout>