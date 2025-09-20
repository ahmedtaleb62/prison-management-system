
@extends('Admin.dashboard')

@section('content')
<div class="min-h-screen p-6 bg-gray-50">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-4">Modifier le Prisonnier</h2>

        <form action="{{ route('admin.prisonniers.update', $prisonnier->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-sm">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom', $prisonnier->nom) }}" class="form-input w-full" required>
                </div>

                <div>
                    <label class="block font-medium text-sm">Prénom</label>
                    <input type="text" name="prenom" value="{{ old('prenom', $prisonnier->prenom) }}" class="form-input w-full" required>
                </div>

                <div>
                    <label class="block font-medium text-sm">Matricule</label>
                    <input type="text" name="matricule" value="{{ old('matricule', $prisonnier->matricule) }}" class="form-input w-full">
                </div>

                <div>
                    <label class="block font-medium text-sm">Sexe</label>
                    <select name="sexe" class="form-select w-full" required>
                        <option value="Homme" {{ $prisonnier->sex == 'Homme' ? 'selected' : '' }}>Homme</option>
                        <option value="Femme" {{ $prisonnier->sex == 'Femme' ? 'selected' : '' }}>Femme</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-sm">Date de naissance</label>
                    <input type="date" name="date_naissance" value="{{ old('date_naissance', $prisonnier->date_naissance) }}" class="form-input w-full">
                </div>

                <div>
                    <label class="block font-medium text-sm">Date d'arrestation</label>
                    <input type="date" name="date_arrestation" value="{{ old('date_arrestation', $prisonnier->date_arrestation) }}" class="form-input w-full">
                </div>

                <div>
                    <label class="block font-medium text-sm">Crime</label>
                    <input type="text" name="crime" value="{{ old('crime', $prisonnier->crime) }}" class="form-input w-full">
                </div>

                <div>
                    <label class="block font-medium text-sm">Cellule</label>
                    <select name="cellule_id" class="form-select w-full">
                        @foreach($cellules as $cellule)
                            <option value="{{ $cellule->id }}" {{ $prisonnier->cellule_id == $cellule->id ? 'selected' : '' }}>{{ $cellule->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-sm">Officier</label>
                    <select name="officier_id" class="form-select w-full">
                        @foreach($officiers as $officier)
                            <option value="{{ $officier->id }}" {{ $prisonnier->officier_id == $officier->id ? 'selected' : '' }}>{{ $officier->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-sm">Médecin</label>
                    <select name="medecin_id" class="form-select w-full">
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id }}" {{ $prisonnier->medecin_id == $medecin->id ? 'selected' : '' }}>{{ $medecin->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-sm">Avocat</label>
                    <select name="avocat_id" class="form-select w-full">
                        @foreach($avocats as $avocat)
                            <option value="{{ $avocat->id }}" {{ $prisonnier->avocat_id == $avocat->id ? 'selected' : '' }}>{{ $avocat->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-sm">État</label>
                    <select name="etat" class="form-select w-full" required>
                        <option value="condamné" {{ $prisonnier->etat == 'condamné' ? 'selected' : '' }}>Condamné</option>
                        <option value="en attente de jugement" {{ $prisonnier->etat == 'en attente de jugement' ? 'selected' : '' }}>En attente de jugement</option>
                        <option value="libéré" {{ $prisonnier->etat == 'libéré' ? 'selected' : '' }}>Libéré</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium text-sm">Date de fin de peine</label>
                    <input type="date" name="date_fin_peine" value="{{ old('date_fin_peine', $prisonnier->date_fin_peine) }}" class="form-input w-full">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-medium text-sm">Description</label>
                    <textarea name="description" rows="4" class="form-textarea w-full">{{ old('description', $prisonnier->description) }}</textarea>
                </div>
            </div>

            <div class="mt-6 text-right">
                <a href="{{ route('admin.prisonniers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Annuler</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
