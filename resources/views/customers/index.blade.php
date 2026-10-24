<x-layout title="Hôtel CRM - Gestion des Clients">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <div id="app">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-dark">Gestion des Clients</h1>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-5 text-center">

                <div class="py-4">
                    @if (count($customers) > 0)
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Email</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Date dernier séjour</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($customers as $customer)
                                    <tr>
                                        <td>{{ $customer->email }}</td>
                                        <td>{{ $customer->lastname }}</td>
                                        <td>{{ $customer->firstname }}</td>
                                        <td>
                                            {{ $customer->stays_max_start_date ? \Carbon\Carbon::parse($customer->stays_max_start_date)->format('d/m/Y') : 'Aucun séjour' }}
                                        </td>
                                        <td>
                                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-primary btn-sm">Voir la fichier client</a>
                                        </td>
                                    </tr>
                                @endforeach
                                
                                {{ $customers->links() }}
                            </tbody>
                        </table>
                    @else
                        <div class="mb-3 text-muted" style="font-size: 3rem;">🛏️</div>
                        <h4 class="text-muted">Aucune réservation</h4>
                        <p class="text-secondary mb-0">
                            La liste des clients enregistrés apparaîtra ici.
                        </p>
                    @endif
                </div>
                
            </div>
        </div>

    </div>
</x-layout>
