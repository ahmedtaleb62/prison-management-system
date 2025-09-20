
@extends('Officier.dashboard') {{-- Change si besoin --}}

@section('content')
    <h2 class="text-xl font-bold mb-4">Visites de mes prisonniers</h2>

    @if($visites->isEmpty())
        <p>Aucune visite enregistrée.</p>
    @else
        <table class="table-auto w-full border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Prisonnier</th>
                    <th class="border px-4 py-2">Visiteur</th>
                    <th class="border px-4 py-2">Date</th>
                    <th class="border px-4 py-2">Rémarques</th>
                </tr>
            </thead>
            <tbody>
                @foreach($visites as $visite)
                    <tr>
                        <td class="border px-4 py-2">{{ $visite->prisonnier->nom }} {{ $visite->prisonnier->prenom }}</td>
                        <td class="border px-4 py-2">{{ $visite->nom_visiteur }}</td>
                        <td class="border px-4 py-2">{{ $visite->date_visite }}</td>
                        <td class="border px-4 py-2">{{ $visite->remarques }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
