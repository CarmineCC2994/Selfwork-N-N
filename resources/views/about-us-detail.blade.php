<x-layout :title="$user['name'] . ' ' . $user['surname'] . ' - Botanica Shop'">
    <header>
      <div class="container-fluid header">
        <div class="row h-100 justify-content-center align-items-center">
          <div class="col-md-6 col-12 text-center">
            <span class="badge bg-success mb-2">Team Botanica Shop</span>
            <h3 class="text-warning text-center text-color fw-bold">{{ $user['name'] }} {{ $user['surname'] }}</h3>
            <h4 class="text-warning text-center text-color mb-4">{{ $user['role'] }}</h4>
            <a href="{{ route('aboutUs') }}" class="btn btn-light btn-sm">
              &larr; Torna al team
            </a>
          </div>
        </div>
      </div>
    </header>
</x-layout>