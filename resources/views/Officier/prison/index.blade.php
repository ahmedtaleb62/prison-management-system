@extends('Officier.dashboard')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">📋 Liste des Prisonniers sous votre responsabilité</h2>

    @if($prisonniers->isEmpty())
        <p>Aucun prisonnier n'est encore associé à vous.</p>
    @else
        <table class="min-w-full bg-white border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border">Matricule</th>
                    <th class="px-4 py-2 border">Nom</th>
                    <th class="px-4 py-2 border">Prénom</th>
                    <th class="px-4 py-2 border">Sexe</th>
                    <th class="px-4 py-2 border">Date de Naissance</th>
                    <th class="px-4 py-2 border">Date Arrestation</th>
                    <th class="px-4 py-2 border">Crime</th>
                    <th class="px-4 py-2 border">Cellule</th>
                    <th class="px-4 py-2 border">Médecin</th>
                    <th class="px-4 py-2 border">Avocat</th>
                    <th class="px-4 py-2 border">État</th>
                    <th class="px-4 py-2 border">Date Fin Peine</th>
                    <th class="px-4 py-2 border">Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prisonniers as $prisonnier)
                    <tr>
                        <td class="px-4 py-2 border">{{ $prisonnier->matricule }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->nom }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->prenom }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->sex }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->date_naissance }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->date_arrestation }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->crime }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->cellule?->nom ?? 'Non assignée' }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->medecin?->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->avocat?->nom ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->etat }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->date_fin_peine }}</td>
                        <td class="px-4 py-2 border">{{ $prisonnier->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
