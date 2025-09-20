
@extends('Admin.dashboard')

@section('content')
<div class="p-6 bg-white rounded shadow max-w-xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Modifier Officier</h2>

    <form action="{{ route('admin.officiers.update', $officier->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Nom</label>
            <input type="text" name="nom" value="{{ old('nom', $officier->nom) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom', $officier->prenom) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Matricule</label>
            <input type="text" name="matricule" value="{{ old('matricule', $officier->matricule) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Téléphone</label>
            <input type="text" name="phone" value="{{ old('phone', $officier->phone) }}" class="w-full border rounded p-2" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Mettre à jour</button>
        <a href="{{ route('admin.officiers.index') }}" class="ml-4 text-gray-600">Annuler</a>
    </form>
</div>
@endsection
