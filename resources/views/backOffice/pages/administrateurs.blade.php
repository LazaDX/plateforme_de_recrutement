@extends('backOffice.layouts.admin')
@section('title', 'Créer un administrateur')

@section('content')

<body class="bg-gray-100">
    <div id="administrateur-app" class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Créer un nouvel administrateur</h1>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <form @submit.prevent="submitForm">
                <div class="mb-4">
                    <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
                    <input v-model="form.nom" type="text" id="nom"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <span v-if="errors.nom" class="text-red-500 text-sm">@{{ errors.nom[0] }}</span>
                </div>
                <div class="mb-4">
                    <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom</label>
                    <input v-model="form.prenom" type="text" id="prenom"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <span v-if="errors.prenom" class="text-red-500 text-sm">@{{ errors.prenom[0] }}</span>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input v-model="form.email" type="email" id="email"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <span v-if="errors.email" class="text-red-500 text-sm">@{{ errors.email[0] }}</span>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <input v-model="form.password" type="password" id="password"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <span v-if="errors.password" class="text-red-500 text-sm">@{{ errors.password[0] }}</span>
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
                    <input v-model="form.password_confirmation" type="password" id="password_confirmation"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="mb-4">
                    <label for="role_id" class="block text-sm font-medium text-gray-700">Rôle</label>
                    <select v-model="form.role_id" id="role_id"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option v-for="role in roles" :value="role.id">@{{ role.nom }}</option>
                    </select>
                    <span v-if="errors.role_id" class="text-red-500 text-sm">@{{ errors.role_id[0] }}</span>
                </div>
                <div class="mb-4">
                    <label for="direction_id" class="block text-sm font-medium text-gray-700">Direction</label>
                    <select v-model="form.direction_id" id="direction_id"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option v-for="direction in directions" :value="direction.id">@{{ direction.nom }}</option>
                    </select>
                    <span v-if="errors.direction_id" class="text-red-500 text-sm">@{{ errors.direction_id[0] }}</span>
                </div>
                <div class="mb-4">
                    <label for="poste_id" class="block text-sm font-medium text-gray-700">Poste</label>
                    <select v-model="form.poste_id" id="poste_id"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option v-for="poste in postes" :value="poste.id">@{{ poste.nom }}</option>
                    </select>
                    <span v-if="errors.poste_id" class="text-red-500 text-sm">@{{ errors.poste_id[0] }}</span>
                </div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Créer</button>
            </form>
        </div>
    </div>

    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    form: {
                        nom: '',
                        prenom: '',
                        email: '',
                        password: '',
                        password_confirmation: '',
                        role_id: '',
                        direction_id: '',
                        poste_id: '',
                    },
                    roles: @json($roles),
                    directions: @json($directions),
                    postes: @json($postes),
                    errors: {},
                };
            },
            methods: {
                async submitForm() {
                    try {
                        const response = await axios.post('{{ route('admin.administrateurs.store') }}', this.form);
                        alert(response.data.message);
                        this.form = {
                            nom: '',
                            prenom: '',
                            email: '',
                            password: '',
                            password_confirmation: '',
                            role_id: '',
                            direction_id: '',
                            poste_id: ''
                        };
                        this.errors = {};
                    } catch (error) {
                        if (error.response && error.response.status === 422) {
                            this.errors = error.response.data.errors;
                        } else {
                            alert('Une erreur est survenue. Veuillez réessayer.');
                        }
                    }
                }
            }
        }).mount('#administrateur-app');
    </script>
</body>
@endsection
