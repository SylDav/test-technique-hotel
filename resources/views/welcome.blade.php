<x-layout title="Hôtel CRM - Gestion des Séjours">

    <div id="app" class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-dark">Gestion des Séjours</h1>

            <a href="{{ route('stays.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-circle"></i> + Nouveau Séjour
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-5 text-center">

                <div class="py-4">
                    <div class="mb-3 text-muted" style="font-size: 3rem;">🛏️</div>
                    <h4 class="text-muted">Aucune réservation</h4>
                    <p class="text-secondary mb-0">
                        La liste des séjours enregistrés apparaîtra ici.
                    </p>
                </div>

            </div>
        </div>

    </div>
</x-layout>
