<x-layout :title="$article->title . ' - Botanica Shop'">
    <div class="container py-4">
        @if (session('message'))
            <div class="alert alert-success py-2 shadow my-4">
                <p class="mb-0">{{ session('message') }}</p>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success py-2 shadow my-4">
                <p class="mb-0">{{ session('success') }}</p>
            </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Torna al catalogo piante
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="row g-0">
                @if ($article->img)
                    <div class="col-md-5">
                        <img src="{{ asset('storage/' . $article->img) }}"
                            class="img-fluid rounded-start w-100 h-100"
                            alt="{{ $article->title }}"
                            style="max-height: 420px; object-fit: cover;">
                    </div>
                @endif

                <div class="{{ $article->img ? 'col-md-7' : 'col-12' }}">
                    <div class="card-body p-4 d-flex flex-column h-100">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <h1 class="h3 card-title mb-0">{{ $article->title }}</h1>

                            @if ($article->category)
                                <span class="badge bg-success fs-6">
                                    {{ $article->category->name }}
                                </span>
                            @endif
                        </div>

                        <p class="text-muted mb-3">
                            <strong>Vivaio / Origine:</strong> {{ $article->author }}
                        </p>

                        <hr>

                        <h2 class="h6 text-uppercase text-muted mb-2">Descrizione e consigli di cura</h2>
                        <div class="card-text flex-grow-1" style="white-space: pre-line;">
                            {{ $article->content }}
                        </div>

                        @if ($article->tags->isNotEmpty())
                            <div class="mt-3">
                                <p class="card-text mb-1 fw-semibold">Tag:</p>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($article->tags as $tag)
                                        <span class="badge bg-secondary">#{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <hr>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
                            <small class="text-muted">
                                Pubblicato il {{ $article->created_at?->format('d/m/Y') }}
                            </small>

                            <div class="d-flex gap-2">
                                <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm">
                                    Modifica
                                </a>

                                <form action="{{ route('articles.destroy', $article) }}" method="POST"
                                    onsubmit="return confirm('Vuoi davvero eliminare questa scheda botanica?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Elimina
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>