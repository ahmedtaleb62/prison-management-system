@extends('Admin.dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tous les rapports médicaux</h2>
    </div>

    @if($rapports->isEmpty())
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="mt-4 text-gray-600">Aucun rapport médical disponible.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($rapports as $rapport)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <!-- En-tête de la carte -->
                <div class="bg-blue-600 px-4 py-3">
                    <h3 class="text-lg font-semibold text-white">
                        {{ $rapport->prisonnier->nom }} {{ $rapport->prisonnier->prenom }}
                        <span class="text-blue-200">({{ $rapport->prisonnier->matricule ?? 'N/A' }})</span>
                    </h3>
                </div>

                <!-- Corps de la carte -->
                <div class="p-4">
                    <div class="space-y-3">
                        <!-- Section Prisonnier -->
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">Informations Prisonnier</h4>
                            <div class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                                <div><span class="font-medium">Sexe:</span> {{ $rapport->prisonnier->sex }}</div>
                                <div><span class="font-medium">Naissance:</span> {{ $rapport->prisonnier->date_naissance }}</div>
                                <div><span class="font-medium">Arrestation:</span> {{ $rapport->prisonnier->date_arrestation }}</div>
                                <div><span class="font-medium">Crime:</span> {{ $rapport->prisonnier->crime }}</div>
                                <div><span class="font-medium">État:</span> {{ $rapport->prisonnier->etat }}</div>
                                <div><span class="font-medium">Fin Peine:</span> {{ $rapport->prisonnier->date_fin_peine ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <!-- Section Personnel -->
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">Personnel Associé</h4>
                            <div class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                                <div><span class="font-medium">Cellule:</span> {{ $rapport->prisonnier->cellule->nom ?? 'N/A' }}</div>
                                <div><span class="font-medium">Officier:</span> {{ $rapport->prisonnier->officier->nom ?? 'N/A' }}</div>
                                <div><span class="font-medium">Médecin:</span> {{ $rapport->prisonnier->medecin->nom ?? 'N/A' }}</div>
                                <div><span class="font-medium">Avocat:</span> {{ $rapport->prisonnier->avocat->nom ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <!-- Section Rapport -->
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">Rapport Médical</h4>
                            <div class="space-y-2 text-sm text-gray-600">
                                <div><span class="font-medium">Date:</span> {{ $rapport->date_rapport }}</div>
                                <div class="line-clamp-3"><span class="font-medium">Description:</span> {{ $rapport->prisonnier->description ?? 'Aucune' }}</div>
                                <div class="line-clamp-3"><span class="font-medium">Rapport:</span> {{ $rapport->rapport }}</div>
                                <div>
                                    <span class="font-medium">Fichier:</span>
                                    @if($rapport->fichier)
                                        <a href="{{ asset('storage/' . $rapport->fichier) }}" class="text-blue-500 hover:text-blue-700 underline" target="_blank">Télécharger</a>
                                    @else
                                        Aucun fichier
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 pt-3 border-t flex justify-end">
                        <form action="{{ route('admin.rapports.destroy', $rapport->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rapport ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

       
    @endif
</div>
@endsection
