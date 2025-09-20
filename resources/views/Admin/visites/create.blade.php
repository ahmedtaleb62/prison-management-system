@extends('Admin.dashboard')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden p-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Ajouter une visite</h2>

    <form action="{{ route('admin.visites.store') }}" method="POST" class="space-y-4">
        @csrf

        <div class="space-y-1">
            <label for="prisonnier_id" class="block text-sm font-medium text-gray-700">Prisonnier :</label>
            <select name="prisonnier_id" required
                    class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                @foreach ($prisonniers as $prisonnier)
                    <option value="{{ $prisonnier->id }}">{{ $prisonnier->nom }} {{ $prisonnier->prenom }}</option>
                @endforeach
            </select>
        </div>

        <div class="space-y-1">
            <label class="block text-sm font-medium text-gray-700">Nom du visiteur :</label>
            <input type="text" name="nom_visiteur" required
                   class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="space-y-1">
            <label class="block text-sm font-medium text-gray-700">Relation :</label>
            <input type="text" name="relation" required
                   class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="space-y-1">
            <label class="block text-sm font-medium text-gray-700">Date de visite :</label>
            <input type="datetime-local" name="date_visite" required
                   class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="space-y-1">
            <label class="block text-sm font-medium text-gray-700">Remarques :</label>
            <textarea name="remarques"
                      class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 h-24"></textarea>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                Ajouter
            </button>
        </div>
    </form>
</div>
@endsection
