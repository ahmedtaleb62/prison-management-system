@extends('Doctor.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Créer un nouveau rapport médical</h1>

    <form action="{{ route('doctor.rapports.store') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="prisonnier_id">
                Prisonnier
            </label>
            <select name="prisonnier_id" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                @foreach ($prisonniers as $prisonnier)
                    <option value="{{ $prisonnier->id }}">{{ $prisonnier->nom }} {{ $prisonnier->prenom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="rapport">
                Rapport médical
            </label>
            <textarea name="rapport" required rows="6" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="date_rapport">
                Date du rapport
            </label>
            <input type="date" name="date_rapport" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="fichier">
                Fichier joint (optionnel)
            </label>
            <input type="file" name="fichier" accept=".pdf,.doc,.docx,.jpg,.png" class="block w-full text-sm text-gray-500
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-md file:border-0
                  file:text-sm file:font-semibold
                  file:bg-blue-50 file:text-blue-700
                  hover:file:bg-blue-100">
            <p class="text-gray-600 text-xs italic">Formats acceptés: PDF, DOC, DOCX, JPG, PNG</p>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Enregistrer le rapport
            </button>
        </div>
    </form>
</div>
@endsection
