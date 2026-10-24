<x-layout title="Hôtel CRM - Fiche Client">

    <div id="app">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-dark">Client "{{ $customer->getFullName() }}"</h1>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-5">

                <div>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary btn-sm">Modifier</a>
                    
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client, ainsi que toutes ses réservations ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </div>
                <div class="py-4">
                    <div class="mb-3">
                        <h4 class="text-dark">Informations Client</h4>
                        <p>Email : {{ $customer->email }}</p>
                        <p>Nom : {{ $customer->lastname }}</p>
                        <p>Prénom : {{ $customer->firstname }}</p>
                    </div>
                    <div class="mb-3">
                        <h4 class="text-dark">Réservations</h4>
                        @if( $customer->stays->count() > 0)
                            <p>Date dernier séjour : {{ $customer->stays->first()->start_date->format('d/m/Y') }}</p>
                            <p>Nombre total de séjour(s) : {{ $customer->stays->count() }}</p>
                            <p>Total dépensé : {{ number_format($customer->stays->sum('price'), 2, ',', ' ') }} €</p>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Chambre</th>
                                        <th>Date de début</th>
                                        <th>Date de fin</th>
                                        <th>Prix</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($customer->stays as $stay)
                                        <tr>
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
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center">
                                <div class="mb-3 text-muted" style="font-size: 3rem;">🛏️</div>
                                <h4 class="text-muted">Aucune réservation pour ce client</h4>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</x-layout>
