
@extends('Admin.dashboard')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md mt-10">
    <h2 class="text-2xl font-bold mb-4 text-center">➕ Ajouter une nouvelle cellule</h2>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.cellules.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="nom" class="block text-sm font-medium text-gray-700">Nom de la cellule</label>
            <input type="text" name="nom" id="nom" class="w-full border border-gray-300 rounded px-3 py-2 mt-1" value="{{ old('nom') }}" required>
        </div>

        <div class="mb-4">
            <label for="capacite" class="block text-sm font-medium text-gray-700">Capacité</label>
            <input type="number" name="capacite" id="capacite" class="w-full border border-gray-300 rounded px-3 py-2 mt-1" value="{{ old('capacite', 1) }}" required min="1">
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.cellules.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">⬅️ Retour</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">✅ Ajouter</button>
        </div>
    </form>
</div>
@endsection
