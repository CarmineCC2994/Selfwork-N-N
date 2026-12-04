<x-layout>
    <x-slot name="title">Modifica la scheda {{ $article->title }}</x-slot>

    <x-slot name="style">
        <style>
            body {
                background-color: #f3f7f2;
            }
        </style>
    </x-slot>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Modifica la scheda botanica: {{ $article->title }}</h1>

                @if (session('success'))
                    <div class="alert alert-success py-2 shadow my-4">
                        <p class="mb-0">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger shadow my-4 py-2">
                            <p class="mb-0">{{ $error }}</p>
                        </div>
                    @endforeach
                @endif

                <form action="{{ route('articles.update', compact('article')) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Nome pianta / articolo</label>
                        <input name="title"
                            value="{{ old('title', $article->title) }}"
                            type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            id="title">
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Vivaio / Specie di origine</label>
                        <input name="author"
                            value="{{ old('author', $article->author) }}"
                            type="text"
                            class="form-control @error('author') is-invalid @enderror"
                            id="author">
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoria</label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Seleziona una categoria --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Descrizione e consigli di cura</label>
                        <textarea name="content"
                            class="form-control @error('content') is-invalid @enderror"
                            placeholder="Esposizione alla luce, frequenza irrigazione, temperatura ideale..."
                            id="content"
                            cols="30"
                            rows="8">{{ old('content', $article->content) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">Tag / Caratteristiche</label>
                            <a href="{{ route('tags.create') }}" class="small">+ Nuovo tag</a>
                        </div>

                        @php
                            $selectedTags = old('tags', $article->tags->pluck('id')->toArray());
                        @endphp

                        @forelse ($tags as $tag)
                            <div class="form-check">
                                <input type="checkbox"
                                    value="{{ $tag->id }}"
                                    name="tags[]"
                                    class="form-check-input"
                                    id="tag-{{ $tag->id }}"
                                    @checked(in_array($tag->id, $selectedTags))>
                                <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Nessun tag disponibile.</p>
                        @endforelse
                    </div>

                    @if ($article->img)
                        <div class="mb-3">
                            <p class="form-label mb-1">Foto attuale</p>
                            <img src="{{ asset('storage/' . $article->img) }}"
                                alt="{{ $article->title }}"
                                class="img-thumbnail"
                                style="max-height: 160px;">
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="img" class="form-label">Sostituisci foto della pianta (opzionale)</label>
                        <input name="img"
                            type="file"
                            class="form-control @error('img') is-invalid @enderror"
                            id="img"
                            accept="image/*">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Salva modifiche</button>
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-secondary">Annulla</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>