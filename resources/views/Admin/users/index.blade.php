

@extends('Admin.dashboard')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Liste des Utilisateurs</h2>
<a class="btn btn-info" href="{{route('admin.users.create')}}">Create User</a>
    @if ($users->isEmpty())
        <p class="text-gray-600">Aucun officier enregistré.</p>
    @else
        <table class="w-full border bg-white rounded shadow">
            <thead class="bg-blue-800 text-white">
                <tr>
                    <th class="py-2 px-4 text-left">ID</th>
                    <th class="py-2 px-4 text-left">Nom</th>
                    <th class="py-2 px-4 text-left">Prénom</th>
                    <th class="py-2 px-4 text-left">Matricule</th>
                    <th class="py-2 px-4 text-left">Téléphone</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="border-t hover:bg-gray-100">
                        <td class="py-2 px-4">{{ $user->id }}</td>
                        <td class="py-2 px-4">{{ $user->nom }}</td>
                        <td class="py-2 px-4">{{ $user->prenom }}</td>
                        <td class="py-2 px-4">{{ $user->matricule }}</td>
                        <td class="py-2 px-4">{{ $user->phone }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
