<x-layout title="Hôtel CRM - Gestion des Séjours">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <div id="app">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-dark">Gestion des Séjours</h1>

            <a href="{{ route('stays.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-circle"></i> + Nouveau Séjour
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-5 text-center">

                <div class="py-4">
                    @if (count($stays) > 0)
                    <div class="text-start">
                        <a href="{{ route('stays.index', ['sort' => 'price', 'direction' => 'asc']) }}" class="btn btn-primary btn-sm">Tri par prix ASC</a>
                        <a href="{{ route('stays.index', ['sort' => 'price', 'direction' => 'desc']) }}" class="btn btn-primary btn-sm">Tri par prix DESC</a>
                        <a href="{{ route('stays.index', ['sort' => 'date', 'direction' => 'asc']) }}" class="btn btn-primary btn-sm">Tri par date ASC</a>
                        <a href="{{ route('stays.index', ['sort' => 'date', 'direction' => 'desc']) }}" class="btn btn-primary btn-sm">Tri par date DESC</a>
                    
                    </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Chambre</th>
                                    <th>Date de début</th>
                                    <th>Date de fin</th>
                                    <th>Prix</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stays as $stay)
                                    <tr>
                                        <td>{{ $stay->customer->getFullName() }}</td>
                                        <td>{{ $stay->room_number }}</td>
                                        <td>{{ $stay->start_date->format('d/m/Y') }}</td>
                                        <td>{{ $stay->end_date->format('d/m/Y') }}</td>
                                        <td>{{ number_format($stay->price, 2, ',', ' ') }} €</td>
                                        <td>{{ $stay->status->label() }}</td>
                                        <td>
                                            <a href="{{ route('stays.edit', $stay) }}" class="btn btn-primary btn-sm">Modifier</a>
                                            <form action="{{ route('stays.destroy', $stay) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                            </form>
                                            <a href="{{ route('customers.show', $stay->customer) }}" class="btn btn-primary btn-sm">Voir client</a>
                                        </td>
                                    </tr>
                                @endforeach
                                
                                {{ $stays->links() }}
                            </tbody>
                        </table>
                    @else
                        <div class="mb-3 text-muted" style="font-size: 3rem;">🛏️</div>
                        <h4 class="text-muted">Aucune réservation</h4>
                        <p class="text-secondary mb-0">
                            La liste des séjours enregistrés apparaîtra ici.
                        </p>
                    @endif
                </div>
                
            </div>
        </div>

    </div>
</x-layout>
