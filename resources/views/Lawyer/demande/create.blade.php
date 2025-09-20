
@extends('Lawyer.dashboard')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white shadow">
    <h2 class="text-xl font-bold mb-4">Faire une demande de visite</h2>

    <form action="{{ route('lawyer.demande.store') }}" method="POST">
        @csrf

        <label class="block mb-2">Prisonnier</label>
        <select name="prisonnier_id" class="w-full mb-4 border p-2" required>
            @foreach($prisonniers as $prisonnier)
                <option value="{{ $prisonnier->id }}">
                    {{ $prisonnier->nom }} {{ $prisonnier->prenom }} ({{ $prisonnier->matricule }})
                </option>
            @endforeach
        </select>

        <label class="block mb-2">Date souhaitée</label>
        <input type="date" name="date_souhaitee" class="w-full mb-4 border p-2" required>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Envoyer</button>
    </form>
</div>
@endsection
