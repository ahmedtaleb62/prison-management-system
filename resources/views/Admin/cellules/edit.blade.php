
@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-bold mb-4">✏️ Modifier Cellule</h2>

    <form action="{{ route('admin.cellules.update', $cellule->id) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="nom">
                Nom de la cellule
            </label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $cellule->nom) }}" required
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="capacite">
                Capacité
            </label>
            <input type="number" id="capacite" name="capacite" value="{{ old('capacite', $cellule->capacite) }}" required min="1"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="flex items-center justify-between">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                💾 Enregistrer
            </button>
            <a href="{{ route('admin.cellules.index') }}" class="inline-block align-baseline font-bold text-sm text-gray-600 hover:text-gray-800">
                ⬅️ Retour
            </a>
        </div>
    </form>
</div>
@endsection
