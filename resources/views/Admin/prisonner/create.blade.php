@extends('Admin.dashboard')

@section('content')
<div class="min-h-screen p-6 flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-4xl bg-white rounded-xl shadow-lg overflow-hidden border border-gray-300">
        <!-- En-tête style prison -->
        <div class="bg-gray-800 text-white p-6 border-b border-gray-600">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        FICHE D'INCARCÉRATION
                    </h2>
                    <p class="text-sm text-gray-300 mt-1">Formulaire d'enregistrement PN-{{ date('Y') }}</p>
                </div>
                <div class="bg-gray-700 px-3 py-1 rounded-full text-xs font-medium">
                    N° {{ str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('admin.prisonniers.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Section 1 - Identité -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-800 border-l-4 border-gray-600 pl-3 mb-4">
                        I. IDENTITÉ DU DÉTENU
                    </h3>
                </div>

                <!-- Matricule -->
                <div>
                    <label for="matricule" class="block text-sm font-medium text-gray-700 mb-1">Matricule *</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                            #
                        </div>
                        <input type="text" name="matricule" id="matricule"
                               class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                               required value="{{ old('matricule') }}">
                        @error('matricule')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Nom -->
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                    <input type="text" name="nom" id="nom"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                           required value="{{ old('nom') }}">
                    @error('nom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prénom -->
                <div>
                    <label for="prenom" class="block text-sm font-medium text-gray-700 mb-1">Prénom *</label>
                    <input type="text" name="prenom" id="prenom"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                           required value="{{ old('prenom') }}">
                    @error('prenom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sexe -->
                <div>
                    <label for="sexe" class="block text-sm font-medium text-gray-700 mb-1">Sexe *</label>
                    <select name="sex" id="sexe"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition" required>
                        <option value="Homme" {{ old('sexe') == 'Homme' ? 'selected' : '' }}>Homme</option>
                        <option value="Femme" {{ old('sexe') == 'Femme' ? 'selected' : '' }}>Femme</option>
                    </select>
                    @error('sex')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date de naissance -->
                <div>
                    <label for="date_naissance" class="block text-sm font-medium text-gray-700 mb-1">Date de naissance *</label>
                    <input type="date" name="date_naissance" id="date_naissance"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                           required value="{{ old('date_naissance') }}">
                    @error('date_naissance')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>


 <!-- Crime -->
                <div>
                    <label for="crime" class="block text-sm font-medium text-gray-700 mb-1">Crime *</label>
                    <input type="text" name="crime" id="crime"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                           required value="{{ old('crime') }}">
                    @error('crime')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>




            </div>

            <!-- Section 2 - Détention -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-800 border-l-4 border-gray-600 pl-3 mb-4">
                        II. DONNÉES DE DÉTENTION
                    </h3>
                </div>

                <!-- Date d'arrestation -->
                <div>
                    <label for="date_arrestation" class="block text-sm font-medium text-gray-700 mb-1">Date d'arrestation *</label>
                    <input type="date" name="date_arrestation" id="date_arrestation"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                           required value="{{ old('date_arrestation') }}">
                    @error('date_arrestation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cellule -->
                <div>
                    <label for="cellule_id" class="block text-sm font-medium text-gray-700 mb-1">Cellule *</label>
                    <select name="cellule_id" id="cellule_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition" required>
                        <option value="">-- Sélectionnez une cellule --</option>
                        @foreach ($cellules as $cellule)
                            <option value="{{ $cellule->id }}" {{ old('cellule_id') == $cellule->id ? 'selected' : '' }}>
                                Cellule {{ $cellule->nom }} ({{ $cellule->type }})
                            </option>
                        @endforeach
                    </select>
                    @error('cellule_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Statut pénal -->
                <div>
                    <label for="etat" class="block text-sm font-medium text-gray-700 mb-1">Statut pénal *</label>
                    <select name="etat" id="etat"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                        onchange="togglePeineField()" required>
                        <option value="en attente de jugement" {{ old('etat') == 'en attente de jugement' ? 'selected' : '' }}>En attente de jugement</option>
                        <option value="condamné" {{ old('etat') == 'condamné' ? 'selected' : '' }}>Condamné</option>
                        <option value="libéré" {{ old('etat') == 'libéré' ? 'selected' : '' }}>Libéré</option>
                    </select>
                    @error('etat')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date de fin de peine (conditionnelle) -->
                <div id="peineField" style="display: {{ old('etat') == 'condamné' ? 'block' : 'none' }};">
                    <label for="date_fin_peine" class="block text-sm font-medium text-gray-700 mb-1">Date de fin de peine</label>
                    <input type="date" name="date_fin_peine" id="date_fin_peine"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                           value="{{ old('date_fin_peine') }}">
                    @error('date_fin_peine')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Section 3 - Personnel -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div class="md:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-800 border-l-4 border-gray-600 pl-3 mb-4">
                        III. PERSONNEL ASSIGNÉ
                    </h3>
                </div>

                <!-- Officier -->
                <div>
                    <label for="officier_id" class="block text-sm font-medium text-gray-700 mb-1">Officier responsable *</label>
                    <select name="officier_id" id="officier_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition" required>
                        <option value="">-- Sélectionnez un officier --</option>
                        @foreach ($officiers as $officier)
                            <option value="{{ $officier->id }}" {{ old('officier_id') == $officier->id ? 'selected' : '' }}>
                                OFF. {{ strtoupper($officier->nom) }}
                            </option>
                        @endforeach
                    </select>
                    @error('officier_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Médecin -->
                <div>
                    <label for="medecin_id" class="block text-sm font-medium text-gray-700 mb-1">Médecin référent</label>
                    <select name="medecin_id" id="medecin_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition">
                        <option value="">-- Non assigné --</option>
                        @foreach ($medecins as $medecin)
                            <option value="{{ $medecin->id }}" {{ old('medecin_id') == $medecin->id ? 'selected' : '' }}>
                                DR. {{ $medecin->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('medecin_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Avocat -->
                <div>
                    <label for="avocat_id" class="block text-sm font-medium text-gray-700 mb-1">Avocat</label>
                    <select name="avocat_id" id="avocat_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition">
                        <option value="">-- Non assigné --</option>
                        @foreach ($avocats as $avocat)
                            <option value="{{ $avocat->id }}" {{ old('avocat_id') == $avocat->id ? 'selected' : '' }}>
                                ME. {{ $avocat->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('avocat_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Section 4 - Dossier -->
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-800 border-l-4 border-gray-600 pl-3 mb-4">
                    IV. DOSSIER CRIMINEL
                </h3>
                <textarea name="description" id="description" rows="5"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white transition"
                          placeholder="Détails des faits, condamnations antérieures, observations...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="flex justify-between pt-6 mt-8 border-t border-gray-300">
                <a href="{{ route('admin.prisonniers.index') }}" class="px-6 py-2 border border-gray-400 rounded-lg text-gray-700 hover:bg-gray-100 transition flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Annuler
                </a>
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-lg shadow hover:shadow-lg transition flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    Enregistrer la fiche
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePeineField() {
        const etat = document.getElementById('etat').value;
        document.getElementById('peineField').style.display = (etat === 'condamné') ? 'block' : 'none';

        // Si le statut est "libéré", on remplit automatiquement la date du jour
        if (etat === 'libéré') {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date_fin_peine').value = today;
        }
    }

    // Initialisation au chargement
    document.addEventListener('DOMContentLoaded', function() {
        togglePeineField();

        // Si le statut est "libéré" et qu'aucune date n'est définie, on met la date du jour
        if (document.getElementById('etat').value === 'libéré' && !document.getElementById('date_fin_peine').value) {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date_fin_peine').value = today;
        }
    });
</script>
@endsection
