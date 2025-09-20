
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-6 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Connexion</h2>

        @if ($errors->any())
            <div class="mb-4 text-red-600 text-sm">
                @foreach ($errors->all() as $error)
                    <div>- {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label for="matricule" class="block text-gray-700">Matricule</label>
                <input type="text" name="matricule" id="matricule"
                       class="w-full border rounded px-3 py-2"
                       value="{{ old('matricule') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label for="phone" class="block text-gray-700">Téléphone</label>
                <input type="text" name="phone" id="phone"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">
                Se connecter
            </button>
        </form>
    </div>
</body>
</html>
