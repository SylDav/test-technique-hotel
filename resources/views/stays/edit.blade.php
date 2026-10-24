<x-layout title="Hôtel CRM - Modifier un Séjour">

    <div id="app">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-dark">Modifier un Séjour</h1>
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
                    <form action="{{ route('stays.update', $stay->id) }}" method="POST" class="text-start">
                        @csrf
                        @method('PUT')

                        <label for="room_number" class="form-label">Numéro de chambre</label>
                        <input type="text" name="room_number" id="room_number" class="form-control" value="{{ old('stay.room_number', $stay->room_number) }}">
                        
                        <label for="start_date" class="form-label">Date de début</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('stay.start_date', $stay->start_date->format('Y-m-d')) }}">

                        <label for="end_date" class="form-label">Date de fin</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('stay.end_date', $stay->end_date->format('Y-m-d')) }}">

                        <label for="price" class="form-label">Prix de la chambre</label>
                        <input type="number" name="price" id="price" class="form-control" value="{{ old('stay.price', $stay->price) }}" step="0.01">

                        <label for="status" class="form-label">Statut</label>
                        <select name="status" id="status" class="form-control">
                            @foreach ($stayStatuses as $status)
                                <option value="{{ $status->value }}" {{ old('stay.status', $stay->status) === $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                                
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary">Modifier le Séjour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>