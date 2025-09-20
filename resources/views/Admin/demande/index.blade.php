@extends('Admin.dashboard')

@section('content')
<div class="container mx-auto p-4" x-data="{ openModalId: null }">
    <h2 class="text-2xl font-bold mb-4">📋 Liste des Demandes de Visite</h2>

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
                            <!-- Ouvre la modale en stockant l'ID -->
                            <button
                                @click="openModalId = {{ $demande->id }}"
                                class="text-blue-600 hover:underline"
                            >Répondre</button>
                        </td>
                    </tr>

                    <!-- Modal -->
                    <div
                        x-show="openModalId === {{ $demande->id }}"
                        class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-50 z-50"
                        style="display: none;"
                    >
                        <div class="bg-white p-6 rounded shadow-md w-full max-w-md" @click.away="openModalId = null">
                            <h3 class="text-lg font-semibold mb-4">Répondre à la demande</h3>
                            <form action="{{ route('admin.demande.update', $demande->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label for="statut" class="block font-medium mb-1">Statut</label>
                                    <select name="statut" required class="w-full border p-2">
                                        <option value="acceptee" {{ $demande->statut === 'acceptee' ? 'selected' : '' }}>Acceptée</option>
                                        <option value="refusee" {{ $demande->statut === 'refusee' ? 'selected' : '' }}>Refusée</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label for="date_validee" class="block font-medium mb-1">Date de visite validée</label>
                                    <input type="date" name="date_validee" value="{{ $demande->date_validee ?? $demande->date_souhaitee }}" class="w-full border p-2" required>
                                </div>

                                <div class="mb-4">
                                        <label for="remaque">Rémarques:</label>
                                       <textarea name="remarque" required rows="6" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                                </div>

                                <div class="flex justify-end space-x-2">
                                    <button type="button" @click="openModalId = null" class="bg-gray-500 text-white px-4 py-2 rounded">Annuler</button>
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Valider</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<!-- AlpineJS CDN si non inclus -->
<script src="//unpkg.com/alpinejs" defer></script>
@endsection
