
@extends('Lawyer.dashboard')

@section('content')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white shadow">
    <h2 class="text-xl font-bold mb-4">Modifier la demande de visite</h2>

    <form action="{{ route('doctor.demande.update', $demande->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p><strong>Prisonnier :</strong> {{ $demande->prisonnier->nom }} {{ $demande->prisonnier->prenom }}</p>

        <label class="block mt-4 mb-2">Date souhaitée</label>
        <input type="date" name="date_souhaitee" value="{{ old('date_souhaitee', $demande->date_souhaitee) }}" class="w-full mb-4 border p-2" required>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Mettre à jour</button>
    </form>
</div>
@endsection
