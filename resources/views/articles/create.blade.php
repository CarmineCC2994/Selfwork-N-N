<x-layout title="Aggiungi pianta">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h1 class="h3 mb-4">Nuova scheda botanica</h1>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Nome pianta / articolo</label>
                        <input type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Es. Monstera Deliciosa">
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Vivaio / Specie di origine</label>
                        <input type="text"
                            class="form-control @error('author') is-invalid @enderror"
                            id="author"
                            name="author"
                            value="{{ old('author') }}"
                            placeholder="Es. Vivaio Verde / Araceae">
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoria</label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Seleziona una categoria --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Descrizione e consigli di cura</label>
                        <textarea class="form-control @error('content') is-invalid @enderror"
                            id="content"
                            name="content"
                            rows="5"
                            placeholder="Esposizione alla luce, frequenza irrigazione, temperatura ideale...">{{ old('content') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">Tag / Caratteristiche</label>
                            <a href="{{ route('tags.create') }}" class="small">+ Nuovo tag</a>
                        </div>

                        @forelse ($tags as $tag)
                            <div class="form-check">
                                <input type="checkbox"
                                    value="{{ $tag->id }}"
                                    name="tags[]"
                                    class="form-check-input"
                                    id="tag-{{ $tag->id }}"
                                    @checked(in_array($tag->id, old('tags', [])))>
                                <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Nessun tag disponibile.</p>
                        @endforelse
                    </div>

                    <div class="mb-4">
                        <label for="img" class="form-label">Foto della pianta (opzionale)</label>
                        <input type="file"
                            class="form-control @error('img') is-invalid @enderror"
                            id="img"
                            name="img"
                            accept="image/*">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Salva pianta</button>
                        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Annulla</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>