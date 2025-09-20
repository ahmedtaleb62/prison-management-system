
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système Pénitentiaire National</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        .title-font {
            font-family: 'Playfair Display', serif;
        }
        .navbar-link {
            position: relative;
        }
        .navbar-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #3B82F6;
            transition: width 0.3s ease;
        }
        .navbar-link:hover::after {
            width: 100%;
        }
        .prison-card {
            transition: transform 0.3s ease;
        }
        .prison-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-gray-900 text-white shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <div class="bg-blue-600 p-2 rounded mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4" />
                        </svg>
                    </div>
                    <h1 class="title-font text-2xl font-bold">Système Pénitentiaire National</h1>
                </div>

                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="navbar-link font-medium">Accueil</a>
                    <a href="#" class="navbar-link font-medium">Établissements</a>
                    <a href="#" class="navbar-link font-medium">Règlementation</a>
                    <a href="#" class="navbar-link font-medium">Statistiques</a>
                    <a href="{{route('login')}}" class="navbar-link font-medium">Login</a>
                </nav>

                <button class="md:hidden focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-blue-800 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="title-font text-4xl md:text-5xl font-bold mb-4">Transparence et information pénitentiaire</h2>
            <p class="text-xl max-w-3xl mx-auto mb-8">Accédez aux informations sur notre système pénitentiaire, les établissements et les programmes de réinsertion</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#" class="bg-white text-blue-800 font-bold py-3 px-6 rounded-lg hover:bg-gray-100 transition duration-300">Rechercher un détenu</a>
                <a href="#" class="bg-transparent border-2 border-white font-bold py-3 px-6 rounded-lg hover:bg-white hover:text-blue-800 transition duration-300">Visiter un établissement</a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-12">
        <!-- Prisons Section -->
        <section class="mb-16">
            <div class="flex justify-between items-center mb-8">
                <h2 class="title-font text-3xl font-bold text-gray-800">Nos établissements pénitentiaires</h2>
                <a href="#" class="text-blue-600 font-medium hover:underline">Voir tous →</a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Prison Card 1 -->
                <div class="prison-card bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="h-48 bg-gray-300 flex items-center justify-center">
                        <span class="text-gray-500">Image de la prison</span>
                    </div>
                    <div class="p-6">
                        <h3 class="title-font text-xl font-bold mb-2">Centre Pénitentiaire de Marseille</h3>
                        <p class="text-gray-600 mb-4">Établissement pour peines de moyenne et longue durée avec capacité d'accueil de 750 détenus.</p>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Type: Maison centrale</span>
                            <span>Ouvert: 1985</span>
                        </div>
                    </div>
                </div>

                <!-- Prison Card 2 -->
                <div class="prison-card bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="h-48 bg-gray-300 flex items-center justify-center">
                        <span class="text-gray-500">Image de la prison</span>
                    </div>
                    <div class="p-6">
                        <h3 class="title-font text-xl font-bold mb-2">Maison d'Arrêt de Paris-La Santé</h3>
                        <p class="text-gray-600 mb-4">Principal établissement pour prévenus et condamnés à de courtes peines en région parisienne.</p>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Type: Maison d'arrêt</span>
                            <span>Ouvert: 1867</span>
                        </div>
                    </div>
                </div>

                <!-- Prison Card 3 -->
                <div class="prison-card bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="h-48 bg-gray-300 flex items-center justify-center">
                        <span class="text-gray-500">Image de la prison</span>
                    </div>
                    <div class="p-6">
                        <h3 class="title-font text-xl font-bold mb-2">Centre de Détention de Lille</h3>
                        <p class="text-gray-600 mb-4">Établissement pour peines de moyenne durée avec programmes intensifs de réinsertion.</p>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Type: Centre de détention</span>
                            <span>Ouvert: 1992</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="mb-16 bg-gray-100 rounded-xl p-8">
            <h2 class="title-font text-3xl font-bold text-gray-800 mb-8 text-center">Chiffres clés du système pénitentiaire</h2>

            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">58,542</div>
                    <div class="text-gray-700">Détenus incarcérés</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">188</div>
                    <div class="text-gray-700">Établissements</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">71.3%</div>
                    <div class="text-gray-700">Taux d'occupation</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">3,842</div>
                    <div class="text-gray-700">Agents pénitentiaires</div>
                </div>
            </div>
        </section>

        <!-- Prisoner Reinsertion Section -->
        <section class="bg-blue-700 text-white rounded-xl overflow-hidden">
            <div class="grid lg:grid-cols-2">
                <div class="p-8 lg:p-12">
                    <h2 class="title-font text-3xl font-bold mb-4">Programmes de réinsertion</h2>
                    <p class="text-blue-100 mb-6">Notre système pénitentiaire met en œuvre divers programmes visant à préparer les détenus à leur retour dans la société :</p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-1 mr-2 text-blue-300" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Formations professionnelles qualifiantes</span>
                        </li>
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-1 mr-2 text-blue-300" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Ateliers de remise à niveau scolaire</span>
                        </li>
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-1 mr-2 text-blue-300" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Thérapies comportementales</span>
                        </li>
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-1 mr-2 text-blue-300" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Unités de vie familiale</span>
                        </li>
                    </ul>
                    <a href="#" class="inline-block bg-white text-blue-700 font-bold py-3 px-6 rounded-lg hover:bg-gray-100 transition duration-300">En savoir plus</a>
                </div>
                <div class="bg-gray-300 hidden lg:flex items-center justify-center">
                    <span class="text-gray-500">Image des programmes de réinsertion</span>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-6">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="title-font text-xl font-bold mb-4">Système Pénitentiaire</h3>
                    <p class="text-gray-400">Engagé pour une justice humaine et efficace, favorisant la réinsertion et la sécurité publique.</p>
                </div>
                <div>
                    <h3 class="title-font text-xl font-bold mb-4">Liens rapides</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Recherche de détenus</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Règlement visiteurs</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Rapports annuels</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Carrières</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="title-font text-xl font-bold mb-4">Contact</h3>
                    <address class="not-italic text-gray-400">
                        <p>Ministère de la Justice</p>
                        <p>13 place Vendôme</p>
                        <p>75001 Paris</p>
                        <p class="mt-2">Tél: 01 44 77 60 60</p>
                    </address>
                </div>
                <div>
                    <h3 class="title-font text-xl font-bold mb-4">Légal</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Mentions légales</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Protection des données</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Accessibilité</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-6 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-500 text-sm mb-4 md:mb-0">© 2023 Système Pénitentiaire National. Tous droits réservés.</p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                        </svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
