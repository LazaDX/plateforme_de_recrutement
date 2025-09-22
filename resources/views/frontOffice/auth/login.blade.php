<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion Enquêteur</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7fafc;
        }

        .form-container {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .input-field:focus {
            border-color: #4fd1c5;
            box-shadow: 0 0 0 3px rgba(79, 209, 197, 0.2);
        }

        .btn-submit {
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-teal-50 to-blue-50">
    <div class="form-container w-full max-w-md mx-4 bg-white rounded-xl overflow-hidden p-8">
        <!-- Logo INSTAT -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="bg-teal-600 text-white p-3 rounded-lg">
                    <img src="{{ asset('img/instat-logo.png') }}" alt="">
                </div>
            </div>

            <p class="text-gray-600 mt-2">Plateforme enquêteur</p>
        </div>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Identifiant Enquêteur</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-user-tag text-gray-400"></i>
                    </div>
                    <input id="email" name="email" type="email" required autofocus
                        class="w-full pl-10 pr-3 py-3 rounded-lg border border-gray-300 input-field focus:outline-none focus:ring-2 focus:ring-teal-200"
                        value="{{ old('email') }}" placeholder="votre@email.com">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input id="password" name="password" type="password" required
                        class="w-full pl-10 pr-3 py-3 rounded-lg border border-gray-300 input-field focus:outline-none focus:ring-2 focus:ring-teal-200"
                        placeholder="••••••••">
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox"
                        class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-700">
                        Rester connecté
                    </label>
                </div>

                <a href="{{ route('password.request') }}" class="text-sm text-teal-600 hover:text-teal-800">
                    Mot de passe oublié?
                </a>
            </div>

            <button type="submit"
                class="w-full bg-green-200 text-gray px-6 py-3 rounded-lg font-medium btn-submit hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
            </button>

            <div class="text-center text-sm text-gray-600">
                Vous n'avez pas de compte?
                <a href="{{ route('register') }}" class="font-medium text-teal-600 hover:text-teal-500">
                    Créer un compte
                </a>
            </div>
        </form>
    </div>
</body>

</html>