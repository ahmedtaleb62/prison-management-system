
@extends('Lawyer.dashboard')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        Liste des Prisonniers sous votre charge
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($prisonniers as $prisonnier)
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition-shadow duration-300">
            <div class="p-5">
                <div class="flex justify-between items-start">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">
                        {{ $prisonnier->prenom }} {{ $prisonnier->nom }}
                    </h3>
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $prisonnier->matricule }}
                    </span>
                </div>

                <div class="space-y-3 mt-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ $prisonnier->sex }} • {{ $prisonnier->date_naissance }}
                    </div>

                    <div class="text-sm text-gray-600">
                        <div class="font-medium text-gray-900">Crime:</div>
                        {{ $prisonnier->crime }}
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <div class="font-medium text-gray-900">Arrêté le:</div>
                            {{ $prisonnier->date_arrestation }}
                        </div>
                        <div>
                            <div class="font-medium text-gray-900">Fin peine:</div>
                            {{ $prisonnier->date_fin_peine }}
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <div class="font-medium text-gray-900">Cellule:</div>
                            {{ $prisonnier->cellule?->nom ?? '-' }}
                        </div>
                        <div>
                            <div class="font-medium text-gray-900">État:</div>
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $prisonnier->etat === 'En détention' ? 'bg-red-100 text-red-800' :
                                   ($prisonnier->etat === 'Libéré' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $prisonnier->etat }}
                            </span>
                        </div>
                    </div>

                    <div class="text-sm text-gray-600">
                        <div class="font-medium text-gray-900">Officier:</div>
                        {{ $prisonnier->officier?->nom ?? '-' }}
                    </div>

                    <div class="text-sm text-gray-600">
                        <div class="font-medium text-gray-900">Avocat:</div>
                        {{ $prisonnier->avocat?->nom ?? '-' }}
                    </div>

                    @if($prisonnier->description)
                    <div class="text-sm text-gray-600 mt-2">
                        <div class="font-medium text-gray-900">Description:</div>
                        <p class="line-clamp-2">{{ $prisonnier->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
