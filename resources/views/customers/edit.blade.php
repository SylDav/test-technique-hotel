<x-layout title="Hôtel CRM - Modifier un Client">

    <div id="app">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-dark">Modifier un Client</h1>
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
                    <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="text-start">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="lastname" class="form-label">Nom</label>
                            <input type="text" name="lastname" id="lastname" class="form-control" value="{{ old('customer.lastname', $customer->lastname) }}">
                            
                            <label for="firstname" class="form-label">Prénom</label>
                            <input type="text" name="firstname" id="firstname" class="form-control" value="{{ old('customer.firstname', $customer->firstname) }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Modifier le Client</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>