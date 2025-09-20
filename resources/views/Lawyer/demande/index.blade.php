
@extends('Lawyer.dashboard')

@section('content')
    <div class="container mx-auto p-4">
        <h2 class="text-2xl font-bold mb-4">📋 Liste des Demandes de Visite</h2>


 <a href="{{route('lawyer.demande.create')}}">Creer un Démande</a>

        @if($demandes->isEmpty())

            <p>Aucune demande de visite pour l'instant.</p>
        @else
            <table class="min-w-full bg-white border border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-3 border">Prisonnier</th>
                        <th class="p-3 border">Demandé par</th>
                        <th class="p-3 border">Rôle</th>
                        <th class="p-3 border">Date demandée</th>
                        <th class="p-3 border">Statut</th>
                        <th class="p-3 border">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demandes as $demande)
                        <tr>
                            <td class="p-3 border">{{ $demande->prisonnier->nom ?? '-' }}</td>
                            <td class="p-3 border">{{ $demande->demandeur->nom ?? '-' }}</td>
                            <td class="p-3 border">{{ $demande->demandeur->role ?? '-' }}</td>
                            <td class="p-3 border">{{ $demande->date_souhaitee }}</td>
                            <td class="p-3 border">{{ ucfirst($demande->statut) }}</td>
                            <td class="p-3 border">
                                <a href="{{ route('lawyer.demande.edit', $demande->id) }}" class="text-blue-600">✏️ Modifier</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
