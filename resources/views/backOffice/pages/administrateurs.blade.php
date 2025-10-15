@extends('backOffice.layouts.admin')
@section('title', 'Gestion des administrateurs')

@section('content')

<style>
    #slider {
        transition: .4s;
    }

    #slider::before {
        position: absolute;
        content: "";
        height: 12px;
        width: 12px;
        left: 18px;
        top: 2px;
        transition: .4s;
        background: white;
        border-radius: 50%;
        box-shadow: 0 0 1px rgba(0,0,0,0.15);
    }

    input:checked + #slider {
        background: green;
    }

    input:checked + #slider:before {
        transform: translateX(-16px);
    }
</style>

<body class="bg-gray-100">
    <div id="administrateur-app" class="container mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Gestion des administrateurs</h1>
            <button @click="openModal" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nouvel administrateur
            </button>
        </div>

        <!-- Modal de création -->
        <div v-if="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Créer un nouvel administrateur</h3>
                    <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <form @submit.prevent="submitForm" class="max-h-96 overflow-y-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
                            <input v-model="form.nom" type="text" id="nom"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <span v-if="errors.nom" class="text-red-500 text-sm">@{{ errors.nom[0] }}</span>
                        </div>
                        <div class="mb-4">
                            <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom</label>
                            <input v-model="form.prenom" type="text" id="prenom"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <span v-if="errors.prenom" class="text-red-500 text-sm">@{{ errors.prenom[0] }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input v-model="form.email" type="email" id="email"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <span v-if="errors.email" class="text-red-500 text-sm">@{{ errors.email[0] }}</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                            <input v-model="form.password" type="password" id="password"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <span v-if="errors.password" class="text-red-500 text-sm">@{{ errors.password[0] }}</span>
                        </div>
                        <div class="mb-4">
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
                            <input v-model="form.password_confirmation" type="password" id="password_confirmation"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="mb-4">
                            <label for="role_id" class="block text-sm font-medium text-gray-700">Rôle</label>
                            <select v-model="form.role_id" id="role_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sélectionnez un rôle</option>
                                <option v-for="role in roles" :key="role.id" :value="role.id">@{{ role.nom_role }}</option>
                            </select>
                            <span v-if="errors.role_id" class="text-red-500 text-sm">@{{ errors.role_id[0] }}</span>
                        </div>
                        <div class="mb-4">
                            <label for="direction_id" class="block text-sm font-medium text-gray-700">Direction</label>
                            <select v-model="form.direction_id" id="direction_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sélectionnez une direction</option>
                                <option v-for="direction in directions" :key="direction.id" :value="direction.id">@{{ direction.nom_direction }}</option>
                            </select>
                            <span v-if="errors.direction_id" class="text-red-500 text-sm">@{{ errors.direction_id[0] }}</span>
                        </div>
                        <div class="mb-4">
                            <label for="poste_id" class="block text-sm font-medium text-gray-700">Poste</label>
                            <select v-model="form.poste_id" id="poste_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sélectionnez un poste</option>
                                <option v-for="poste in postes" :key="poste.id" :value="poste.id">@{{ poste.nom_poste }}</option>
                            </select>
                            <span v-if="errors.poste_id" class="text-red-500 text-sm">@{{ errors.poste_id[0] }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-6 pt-4 border-t">
                        <button type="button" @click="closeModal" class="mr-3 bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
                            Annuler
                        </button>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Créer l'administrateur
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des administrateurs -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            {{-- <h2 class="text-xl font-semibold mb-4">Liste des administrateurs</h2> --}}
            
            <!-- Filtres et recherche -->
            <div class="mb-4 flex flex-wrap gap-4">
                <input v-model="searchTerm" type="text" placeholder="Rechercher par nom, prénom ou email..."
                    class="flex-1 min-w-64 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <select v-model="statusFilter" class="border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous les statuts</option>
                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                </select>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prénom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rôle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Direction</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Poste</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="admin in filteredAdministrateurs" :key="admin.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">@{{ admin.nom }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">@{{ admin.prenom }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">@{{ admin.email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">@{{ admin.role ? admin.role.nom_role : 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">@{{ admin.direction ? admin.direction.nom_direction : 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">@{{ admin.poste ? admin.poste.nom_poste : 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <span :class="admin.status === 'actif' ? 'bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs' : 'bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs'">
                                    @{{ admin.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center">
                                    <input 
                                        type="checkbox" 
                                        :id="'isActive_' + admin.id" 
                                        class="hidden"
                                        :checked="admin.status === 'actif'"
                                        @change="toggleStatus(admin.id, $event.target.checked)"
                                        @if(auth()->user()->role->nom_role !== 'Super Admin') disabled @endif
                                    >
                                    <label 
                                        :for="'isActive_' + admin.id" 
                                        class="relative mr-4 w-8 h-4 rounded-full transition-colors duration-300"
                                        id="slider"
                                        :class="[
                                            admin.status === 'actif' ? 'bg-green-600' : 'bg-red-600',
                                            '{{ auth()->user()->role->nom_role !== "Super Admin" ? "opacity-50 cursor-not-allowed" : "cursor-pointer" }}'
                                        ]">
                                    </label>

                                    <span class="text-sm font-medium" 
                                        :class="admin.status === 'actif' ? 'text-green-700' : 'text-red-600'">
                                        @{{ admin.status === 'actif' ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>
                            </td>
                            
                        </tr>
                        <tr v-if="filteredAdministrateurs.length === 0">
                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">Aucun administrateur trouvé</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const { createApp } = Vue;

        createApp({
            data() {
                return {
                    showModal: false,
                    searchTerm: '',
                    statusFilter: '',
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
                    administrateurs: @json($administrateurs ?? []),
                    roles: @json($roles),
                    directions: @json($directions),
                    postes: @json($postes),
                    errors: {},
                };
            },
            computed: {
                filteredAdministrateurs() {
                    let filtered = this.administrateurs;
                    
                    // Filtrer par terme de recherche
                    if (this.searchTerm) {
                        const term = this.searchTerm.toLowerCase();
                        filtered = filtered.filter(admin => 
                            admin.nom.toLowerCase().includes(term) ||
                            admin.prenom.toLowerCase().includes(term) ||
                            admin.email.toLowerCase().includes(term)
                        );
                    }
                    
                    // Filtrer par statut
                    if (this.statusFilter) {
                        filtered = filtered.filter(admin => admin.status === this.statusFilter);
                    }
                    
                    return filtered;
                }
            },
            methods: {
                openModal() {
                    this.showModal = true;
                    this.resetForm();
                },
                closeModal() {
                    this.showModal = false;
                    this.resetForm();
                },
                resetForm() {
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
                },
                async submitForm() {
                    try {
                        const response = await axios.post('{{ route('admin.administrateurs.store') }}', this.form);
                        
                        // Afficher un message de succès avec une notification plus élégante
                        this.showSuccessMessage(response.data.message);
                        
                        // Ajouter le nouvel admin à la liste
                        this.administrateurs.push(response.data.admin);
                        
                        // Fermer le modal et réinitialiser le formulaire
                        this.closeModal();
                        
                    } catch (error) {
                        if (error.response && error.response.status === 422) {
                            this.errors = error.response.data.errors;
                        } else {
                            this.showErrorMessage('Une erreur est survenue. Veuillez réessayer.');
                        }
                    }
                },
                showSuccessMessage(message) {
                    // Simple alert pour l'instant, vous pouvez implémenter une notification plus élégante
                    alert(message);
                },
                showErrorMessage(message) {
                    alert(message);
                },
                editAdmin(admin) {
                    // TODO: Implémenter l'édition
                    console.log('Modifier:', admin);
                },
                deleteAdmin(admin) {
                    if (confirm(`Êtes-vous sûr de vouloir supprimer ${admin.prenom} ${admin.nom} ?`)) {
                        // TODO: Implémenter la suppression
                        console.log('Supprimer:', admin);
                    }
                },
                async toggleStatus(id, isChecked) {
                    let newStatus = isChecked ? 'actif' : 'inactif';

                    try {
                        const response = await axios.post(
                            `{{ route('admin.admin.updateStatus', ['id' => 'ID_PLACEHOLDER']) }}`.replace('ID_PLACEHOLDER', id),
                            { status: newStatus }
                        );

                        // Met à jour l'état côté Vue
                        const admin = this.administrateurs.find(a => a.id === id);
                        if (admin) admin.status = newStatus;

                    } catch (error) {
                        alert('Erreur lors de la mise à jour !');
                        console.error(error);
                    }
                }

            },
            mounted() {
                // Fermer le modal si on clique en dehors
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && this.showModal) {
                        this.closeModal();
                    }
                });
            }
        }).mount('#administrateur-app');
    </script>
</body>
@endsection