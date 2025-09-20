<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Médical</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-blue-800 text-white shadow-lg">
            <div class="p-4 border-b border-blue-700">
                <h1 class="text-xl font-bold">Système Pénitentiaire</h1>
                <p class="text-sm text-blue-200">Module Médical</p>
            </div>
            <nav class="p-4">
                <div class="mb-6">
                    <div class="flex items-center space-x-3 p-3 bg-blue-700 rounded-lg">
                        <i class="fas fa-user-md text-xl"></i>
                        <span>Dr. {{ Auth::user()->nom? Auth::user()->nom: '-' }}</span>
                    </div>
                </div>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('doctor.dashboard') }}"
                            class="flex items-center space-x-3 p-3 hover:bg-blue-700 rounded-lg transition">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Tableau de bord</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('doctor.prisonniers.index') }}"
                            class="flex items-center space-x-3 p-3 hover:bg-blue-700 rounded-lg transition">
                            <i class="fas fa-procedures"></i>
                            <span>Mes patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('doctor.rapports.index') }}"
                            class="flex items-center space-x-3 p-3 hover:bg-blue-700 rounded-lg transition">
                            <i class="fas fa-file-medical"></i>
                            <span>Les Rapports</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('doctor.demande.index') }}"
                            class="flex items-center space-x-3 p-3 hover:bg-blue-700 rounded-lg transition">
                            <i class="fas fa-clipboard-list"></i>
                            <span>Démandes de visite</span>
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="absolute bottom-0 w-64 p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center space-x-3 p-3 text-red-300 hover:bg-blue-700 rounded-lg transition w-full">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm">
                <div class="flex justify-between items-center p-4">
                    <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ now()->format('d/m/Y H:i') }}</span>
                        <div class="relative">
                            <i class="fas fa-bell text-gray-500 text-xl"></i>
                            <span class="absolute top-0 right-0 h-2 w-2 rounded-full bg-red-500"></span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                <i class="fas fa-procedures text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm font-medium">Patients suivis</h3>
                                <p class="text-2xl font-bold text-gray-800">{{ $nombrePrisonniers ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-600">
                                <i class="fas fa-file-medical text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm font-medium">Rapports ce mois</h3>
                                <p class="text-2xl font-bold text-gray-800">{{ $nombreRapports ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                                <i class="fas fa-exclamation-triangle text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm font-medium">Cas urgents</h3>
                                <p class="text-2xl font-bold text-gray-800">{{ $urgentCases ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                @yield('content')
            </main>


        </div>
    </div>
</body>

</html>
