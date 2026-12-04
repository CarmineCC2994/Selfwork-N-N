@props(['article'])

<div class="card shadow border-0 h-100" style="width: 18rem;">
    <img
        src="{{ $article->img ? asset('storage/' . $article->img) : 'https://placehold.co/400x500?text=Pianta' }}"
        class="card-img-top"
        alt="Immagine di {{ $article->title }}"
        style="height: 260px; object-fit: cover;"
    >

    <div class="card-body d-flex flex-column">
        @if ($article->category)
            <div class="mb-2">
                <span class="badge bg-success">{{ $article->category->name }}</span>
            </div>
        @endif

        <h5 class="card-title text-truncate" title="{{ $article->title }}">
            {{ $article->title }}
        </h5>

        <h6 class="card-subtitle mb-2 text-muted text-truncate" title="{{ $article->author }}">
            Vivaio: {{ $article->author }}
        </h6>

        <p class="card-text small text-secondary mb-2">
            {{ \Illuminate\Support\Str::limit($article->content, 50) }}
        </p>

        @if ($article->tags->isNotEmpty())
            <div class="d-flex flex-wrap gap-1 mb-3">
                @foreach ($article->tags as $tag)
                    <span class="badge bg-secondary">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        <div class="mt-auto d-flex gap-2">
            <a href="{{ route('articles.show', $article) }}" class="btn btn-success btn-sm">
                Scopri di più
            </a>

            <a href="{{ route('articles.edit', $article) }}" class="btn btn-outline-secondary btn-sm">
                Modifica
            </a>
        </div>
    </div>
</div>