<x-layout title="Contatti - Botanica Shop">
    <header class="header py-5" style="height: auto; min-height: 95vh;">
        <div class="container">

            @if (session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row justify-content-center g-3 mb-5">
                <!-- WHATSAPP -->
                <div class="col-12 col-md-3 box bg-dark bg-opacity-75 border border-light border-opacity-25 rounded p-3 d-flex flex-column justify-content-center align-items-center text-white text-center shadow">
                    <div class="row">
                        <div class="col-12">
                            <i class="icon bi bi-whatsapp text-success"></i>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <p class="mb-0">Consigli botanici su WhatsApp</p>
                        </div>
                    </div>
                </div>

                <!-- INSTAGRAM -->
                <div class="col-12 col-md-3 box bg-dark bg-opacity-75 border border-light border-opacity-25 rounded p-3 d-flex flex-column justify-content-center align-items-center text-white text-center shadow">
                    <div class="row">
                        <div class="col-12">
                            <i class="icon bi bi-instagram text-warning"></i>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <p class="mb-0">Seguici su Instagram</p>
                        </div>
                    </div>
                </div>

                <!-- FACEBOOK -->
                <div class="col-12 col-md-3 box bg-dark bg-opacity-75 border border-light border-opacity-25 rounded p-3 d-flex flex-column justify-content-center align-items-center text-white text-center shadow">
                    <div class="row">
                        <div class="col-12">
                            <i class="icon bi bi-facebook text-info"></i>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <p class="mb-0">La nostra pagina Facebook</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-12 col-md-6 bg-dark bg-opacity-75 border border-light border-opacity-25 p-4 rounded shadow text-white">
                    <h2 class="text-center mb-2 text-white">Contattaci</h2>
                    <p class="text-center text-light text-opacity-75 small mb-4">
                        Hai dubbi sulla cura di una pianta, sulla disponibilità di un articolo o su un ordine? Scrivici.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contacts.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome</label>
                            <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Indirizzo Email</label>
                            <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Messaggio</label>
                            <textarea name="message" class="form-control" id="message" rows="4" placeholder="Scrivi qui la tua domanda (es. cura della Monstera, info spedizione...)">{{ old('message') }}</textarea>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success px-4">Invia messaggio</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </header>
</x-layout>