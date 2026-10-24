<x-layout title="Hôtel CRM - Ajouter un Séjour">

    <div id="app">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-dark">Ajouter un Séjour</h1>
        </div>
        

        <div class="card shadow-sm border-0">
            <div class="card-body p-5 text-center">
                <div class="py-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('stays.store') }}" method="POST" class="text-start">
                        @csrf

                        <div class="mb-3">
                            <h4 class="text-dark">Client</h4>
                            
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="customer[email]" id="email" class="form-control" value="{{ old('customer.email') }}">

                            <label for="firstname" class="form-label">Prénom</label>
                            <input type="text" name="customer[firstname]" id="firstname" class="form-control" value="{{ old('customer.firstname') }}">

                            <label for="lastname" class="form-label">Nom</label>
                            <input type="text" name="customer[lastname]" id="lastname" class="form-control" value="{{ old('customer.lastname') }}">
                        </div>
                        <div class="mb-3">
                            <h4 class="text-dark mt-4">Séjour</h4>
                            <label for="room_number" class="form-label">Numéro de chambre</label>
                            <input type="text" name="stay[room_number]" id="room_number" class="form-control" value="{{ old('stay.room_number') }}">
                            
                            <label for="start_date" class="form-label">Date de début</label>
                            <input type="date" name="stay[start_date]" id="start_date" class="form-control" value="{{ old('stay.start_date') }}">
                            
                            <label for="end_date" class="form-label">Date de fin</label>
                            <input type="date" name="stay[end_date]" id="end_date" class="form-control" value="{{ old('stay.end_date') }}">

                            <label for="price" class="form-label">Prix de la chambre</label>
                            <input type="number" name="stay[price]" id="price" class="form-control" value="{{ old('stay.price') }}" step="0.01">

                            <button type="submit" class="btn btn-primary">Ajouter le Séjour</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>