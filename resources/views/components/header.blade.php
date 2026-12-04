@props(['maintitle' => '', 'subtitle' => ''])

<header class="py-4 mb-4 border-bottom border-success-subtle bg-light">
    <div class="container">
        <h1 class="mb-1 text-success-emphasis">{{ $maintitle }}</h1>
        @if ($subtitle)
            <p class="text-muted mb-0">{{ $subtitle }}</p>
        @endif
    </div>
</header>