@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Gestion des Prisonniers</h1>
        <a href="{{route('admin.prisonniers.create')}}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Ajouter un prisonnier
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($prisonniers as $p)
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition-shadow duration-300">
            <!-- En-tête de la carte -->
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">{{ $p->nom }} {{ $p->prenom }}</h3>
                        <div class="flex items-center mt-1">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                {{ $p->etat == 'condamné' ? 'bg-red-100 text-red-800' :
                                   ($p->etat == 'en attente de jugement' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                {{ $p->etat }}
                            </span>
                            <span class="ml-2 text-sm text-gray-500">#{{ $p->matricule ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.prisonniers.edit', $p->id) }}"
                           class="text-white bg-yellow-500 hover:bg-yellow-600 p-2 rounded-full"
                           title="Modifier">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                        </a>
                        <form action="{{ route('admin.prisonniers.destroy', $p->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce prisonnier ?')"
                                    class="text-white bg-red-500 hover:bg-red-600 p-2 rounded-full"
                                    title="Supprimer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Corps de la carte -->
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                     <div>
                        <p class="text-gray-500 font-medium">Nom:</p>
                        <p>{{ $p->nom }}</p>
                    </div>
                     <div>
                        <p class="text-gray-500 font-medium">Prénom</p>
                        <p>{{ $p->prenom }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Sexe</p>
                        <p>{{ $p->sex }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Date Naissance</p>
                        <p>{{ $p->date_naissance }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Date Arrestation</p>
                        <p>{{ $p->date_arrestation }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Fin de Peine</p>
                        <p>{{ $p->date_fin_peine ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-gray-500 font-medium">Crime</p>
                    <p class="font-medium">{{ $p->crime }}</p>
                </div>

                @if($p->description)
                <div class="mb-4">
                    <p class="text-gray-500 font-medium">Description</p>
                    <p class="text-sm text-gray-600">{{ $p->description }}</p>
                </div>
                @endif

                <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                    <div>
                        <p class="text-gray-500 font-medium">Cellule</p>
                        <p>{{ $p->cellule->nom ?? 'Aucune' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Médecin</p>
                        <p>{{ $p->medecin->nom ?? 'Aucun' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Officier</p>
                        <p>{{ $p->officier->nom ?? 'Aucun' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Avocat</p>
                        <p>{{ $p->avocat->nom ?? 'Aucun' }}</p>
                    </div>
                </div>
            </div>

            <!-- Pied de carte -->
            <div class="bg-gray-50 px-6 py-3 border-t border-gray-200 flex justify-between items-center">
                <span class="text-xs text-gray-500">ID: {{ $p->id }}</span>
                <a href="{{ route('admin.prisonniers.print', $p->id) }}"
                   class="text-gray-700 hover:text-gray-900 bg-white hover:bg-gray-100 px-3 py-1 rounded-md flex items-center text-xs border border-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
                    </svg>
                    Imprimer PDF
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
