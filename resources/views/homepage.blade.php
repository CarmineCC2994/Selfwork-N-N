<x-layout title="Benvenuti in Botanica Shop">
    <header class="header d-flex align-items-center">
        <div class="container py-5">
            <div class="p-5 bg-dark bg-opacity-75 text-white rounded-3 shadow">
                <h1 class="display-5 fw-bold">
                    <i class="bi bi-flower1 me-2 text-success"></i>Botanica Shop
                </h1>
                <p class="col-md-8 fs-5 text-light text-opacity-75">
                    Esplora il catalogo delle piante, gestisci categorie e tag e consulta le schede di cura per ogni specie.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('articles.index') }}" class="btn btn-success">
                        Vai al catalogo piante
                    </a>
                    <a href="{{ route('articles.create') }}" class="btn btn-outline-light">
                        + Aggiungi pianta
                    </a>
                    <a href="{{ route('tags.create') }}" class="btn btn-outline-secondary text-white border-light">
                        + Nuovo tag
                    </a>
                </div>
            </div>
        </div>
    </header>
</x-layout>