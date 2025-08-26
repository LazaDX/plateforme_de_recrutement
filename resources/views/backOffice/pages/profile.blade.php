@extends('backOffice.layouts.admin')

@section('title', 'Mon Profil')

@section('content')
    <div id="profile-app" class="container mx-auto p-6">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Mon Profil</h1>
            <p class="text-gray-600">Gérez vos informations personnelles et votre mot de passe</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Profile Summary -->
            <div class="p-6 bg-white rounded-lg shadow">
                <div class="text-center">
                    <div class="relative mb-4">
                        <div v-if="previewAvatar" class="w-24 h-24 rounded-full mx-auto bg-cover bg-center"
                            :style="{ backgroundImage: `url(${previewAvatar})` }"></div>
                        <div v-else class="w-24 h-24 bg-gray-100 rounded-full mx-auto flex items-center justify-center">
                            <i class="fas fa-user text-gray-600 text-3xl"></i>
                        </div>
                    </div>

                    <h2 class="text-xl font-semibold text-gray-900 mb-1">@{{ formData.nom }}</h2>
                    <p class="text-gray-600 mb-2">@{{ formData.email || 'Non spécifié' }}</p>
                </div>

                <div class="mt-6 space-y-3">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-envelope mr-2"></i>
                        <span>@{{ formData.email }}</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-user-shield mr-2"></i>
                        <span>@{{ adminRole }}</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-calendar mr-2"></i>
                        <span>Membre depuis @{{ memberSince }}</span>
                    </div>
                    <div v-if="admin.last_login_at" class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-clock mr-2"></i>
                        <span>Dernière connexion: @{{ lastLogin }}</span>
                    </div>
                </div>
            </div>

            <!-- Profile Details -->
            <div class="lg:col-span-3 p-6 bg-white rounded-lg shadow">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Informations du profil</h3>
                    <button @click="isEditing ? handleSave() : isEditing = true"
                        :class="['inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium', isEditing ?
                            'bg-blue-600 text-white hover:bg-blue-700' :
                            'border border-gray-300 text-gray-700 hover:bg-gray-50'
                        ]">
                        <i class="fas fa-edit mr-2"></i>
                        @{{ isEditing ? 'Enregistrer les modifications' : 'Modifier le profil' }}
                    </button>
                </div>

                <form @submit.prevent="handleSave">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                                <input type="text" v-model="formData.nom" :disabled="!isEditing" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-50" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse email</label>
                                <input type="email" v-model="formData.email" :disabled="!isEditing" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-50" />
                            </div>
                        </div>

                        <!-- Password Change Section -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-800 mb-4">Changer le mot de passe</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe actuel</label>
                                    <input type="password" v-model="formData.current_password" :disabled="!isEditing"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-50" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
                                    <input type="password" v-model="formData.new_password" :disabled="!isEditing"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-50" />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le nouveau mot de
                                        passe</label>
                                    <input type="password" v-model="formData.new_password_confirmation"
                                        :disabled="!isEditing"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-50" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="isEditing"
                        class="flex items-center justify-end space-x-4 mt-6 pt-6 border-t border-gray-200">
                        <button type="button" @click="cancelEdit"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Annuler
                        </button>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations de compte -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden mt-6">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Informations du compte</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Rôle</p>
                        <p class="font-medium">@{{ adminRole }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Membre depuis</p>
                        <p class="font-medium">@{{ memberSince }}</p>
                    </div>

                    <div v-if="admin.last_login_at">
                        <p class="text-sm text-gray-600">Dernière connexion</p>
                        <p class="font-medium">@{{ lastLogin }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Statut</p>
                        <p class="font-medium text-green-600">Actif</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inclure Vue.js, FontAwesome, et Notyf -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">

    <script>
        const { createApp, ref, computed } = Vue;

        const notyf = new Notyf({
            duration: 4000,
            position: { x: 'right', y: 'top' },
            types: [
                {
                    type: 'success',
                    background: '#10B981',
                    icon: { className: 'fas fa-check-circle', tagName: 'i', color: 'white' }
                },
                {
                    type: 'error',
                    background: '#EF4444',
                    icon: { className: 'fas fa-exclamation-circle', tagName: 'i', color: 'white' }
                }
            ]
        });

        createApp({
            setup() {
                const admin = ref(@json(Auth::guard('admin')->user()));
                const isEditing = ref(false);
                const originalData = ref({});
                const previewAvatar = ref(null);

                const formData = ref({
                    nom: admin.value.nom || '',
                    email: admin.value.email || '',
                    current_password: '',
                    new_password: '',
                    new_password_confirmation: ''
                });

                // Sauvegarder les données originales pour l'annulation
                originalData.value = { ...formData.value };

                const adminRole = computed(() => {
                    return admin.value.role ? admin.value.role.nom_role : 'Administrateur';
                });

                const memberSince = computed(() => {
                    if (!admin.value.created_at) return 'Date inconnue';
                    const date = new Date(admin.value.created_at);
                    return date.toLocaleDateString('fr-FR', {
                        day: '2-digit', month: '2-digit', year: 'numeric'
                    });
                });

                const lastLogin = computed(() => {
                    if (!admin.value.last_login_at) return 'Jamais';
                    const date = new Date(admin.value.last_login_at);
                    return date.toLocaleDateString('fr-FR', {
                        day: '2-digit', month: '2-digit', year: 'numeric',
                        hour: '2-digit', minute: '2-digit'
                    });
                });

                const cancelEdit = () => {
                    formData.value = { ...originalData.value };
                    isEditing.value = false;
                };

                const handleSave = async () => {
                    try {
                        const response = await fetch('{{ route('admin.profile.update') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                ...formData.value,
                                _method: "PUT"
                            })
                        });

                        const data = await response.json();

                        if (response.ok) {
                            // Mettre à jour les données de l'admin
                            admin.value = data.admin;
                            originalData.value = {
                                nom: data.admin.nom,
                                email: data.admin.email,
                                current_password: '',
                                new_password: '',
                                new_password_confirmation: ''
                            };

                            // Réinitialiser les champs de mot de passe
                            formData.value.current_password = '';
                            formData.value.new_password = '';
                            formData.value.new_password_confirmation = '';

                            isEditing.value = false;
                            notyf.success('Profil mis à jour avec succès');
                        } else {
                            if (data.errors) {
                                Object.values(data.errors).forEach(errorMessages => {
                                    errorMessages.forEach(message => notyf.error(message));
                                });
                            } else {
                                notyf.error(data.message || 'Erreur lors de la mise à jour');
                            }
                        }
                    } catch (error) {
                        notyf.error('Une erreur réseau est survenue');
                        console.error('Error:', error);
                    }
                };

                return {
                    admin, isEditing, formData, previewAvatar,
                    adminRole, memberSince, lastLogin,
                    cancelEdit, handleSave
                };
            }
        }).mount('#profile-app');
    </script>
@endsection
