<x-layout title="Chi siamo - Botanica Shop">
    <header>
        <div class="container-fluid header">
            <div class="row h-100 justify-content-around align-items-center py-5">
                <div class="col-12 col-md-6">
                    <h2 class="text-warning text-color text-center fw-bold">Chi siamo</h2>
                    <p class="text-warning text-color fs-5">
                        Siamo un team di botanici, vivaisti e appassionati di verde urbano. Il nostro store nasce con un obiettivo semplice: selezionare piante sane e rigogliose, offrire consigli pratici per la loro cura e accompagnarti nella creazione del tuo angolo verde, dal piccolo balcone cittadino al giardino di casa. Che tu sia alle prime armi o un collezionista esperto, ti aiutiamo a scegliere la pianta giusta per ogni ambiente.
                    </p>
                </div>

                <div class="col-12 col-md-4 d-flex justify-content-center mt-4 mt-md-0">
                    <img
                        src="{{ asset('media/piantinella2.webp') }}"
                        alt="Il team di Botanica Shop e le nostre piante"
                        class="img-fluid rounded-3 shadow border border-warning-subtle"
                    >
                </div>
            </div>
        </div>
    </header>

    <section>
        <div class="container userHeight">
            <div class="row h-100 justify-content-around align-items-center g-4">
                @foreach ($users as $user)
                    <div class="col-12 col-md-4 d-flex justify-content-center">
                        <div class="card border-success-subtle shadow-sm" style="width: 18rem;">
                            <div class="card-body">
                                <h5 class="card-title text-success-emphasis">{{ $user['name'] }} {{ $user['surname'] }}</h5>
                                <h6 class="card-subtitle mb-2 text-body-secondary">{{ $user['role'] }}</h6>
                                <a href="{{ route('aboutUsDetail', ['name' => $user['name']]) }}" class="card-link text-success">Leggi di più</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>