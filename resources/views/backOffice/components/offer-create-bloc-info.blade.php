<div v-if="newField.type === 'bloc_information'" class="mb-4 p-4 bg-indigo-50 rounded-lg border border-indigo-200">
    <h5 class="font-medium text-indigo-800 mb-3">
        <i class="fas fa-layer-group mr-2"></i>Configuration du bloc d'information
    </h5>

    <div class="mb-4 p-3 bg-indigo-100 rounded border border-indigo-300">
        <h6 class="font-medium text-indigo-900 mb-2">
            <i class="fas fa-info-circle mr-2"></i>À propos des blocs d'information
        </h6>
        <div class="text-sm text-indigo-800 space-y-1">
            <div><i class="fas fa-check mr-2"></i>L'utilisateur pourra ajouter plusieurs instances de ce bloc</div>
            <div><i class="fas fa-plus mr-2"></i>Chaque instance contiendra tous les sous-champs configurés</div>
            <div><i class="fas fa-copy mr-2"></i>Idéal pour les expériences, formations, références, etc.</div>
        </div>
    </div>

    <!-- Configuration des sous-champs -->
    <div class="mb-4">
        <h6 class="font-medium text-gray-800 mb-3">
            <i class="fas fa-cogs mr-2"></i>Sous-champs du bloc
        </h6>

        <!-- Liste des sous-champs existants -->
        <div v-if="newField.sub_fields && newField.sub_fields.length > 0" class="space-y-3 mb-4">
            <div v-for="(subField, index) in newField.sub_fields" :key="index"
                class="bg-white p-3 rounded border border-indigo-200 flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="font-medium text-gray-800">@{{ subField.label }}</span>
                        <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded">@{{ subField.type }}</span>
                        <span v-if="subField.obligation" class="text-red-500 text-xs">*</span>
                    </div>
                    <div v-if="subField.options && subField.options.length > 0" class="text-xs text-gray-600">
                        Options: @{{ subField.options.join(', ') }}
                    </div>
                </div>
                <button type="button" @click="removeSubField(index)"
                    class="text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>

        <!-- Formulaire d'ajout de sous-champ -->
        <div class="bg-white p-4 rounded border border-gray-200">
            <h6 class="font-medium text-gray-800 mb-3">Ajouter un sous-champ</h6>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Type</label>
                    <select v-model="newSubField.type"
                        class="w-full px-2 py-2 border border-gray-300 rounded focus:ring focus:ring-indigo-300">
                        <option value="texte">Texte</option>
                        <option value="email">Email</option>
                        <option value="date">Date</option>
                        <option value="long_texte">Zone de texte</option>
                        <option value="nombre">Nombre</option>
                        <option value="liste">Liste déroulante</option>
                        <option value="choix_multiple">Choix multiple</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Label</label>
                    <input v-model="newSubField.label" type="text"
                        class="w-full px-2 py-2 border border-gray-300 rounded focus:ring focus:ring-indigo-300"
                        placeholder="Nom du sous-champ">
                </div>
                <div class="flex items-end">
                    <label class="inline-flex items-center">
                        <input v-model="newSubField.obligation" type="checkbox" class="mr-2">
                        <span class="text-xs text-gray-700">Obligatoire</span>
                    </label>
                </div>
                <div class="flex items-end">
                    <button type="button" @click="addSubField"
                        class="w-full px-3 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        <i class="fas fa-plus mr-1"></i>Ajouter
                    </button>
                </div>
            </div>

            <!-- Configuration des options pour liste/choix multiple -->
            <div v-if="newSubField.type === 'liste' || newSubField.type === 'choix_multiple'"
                class="p-3 bg-blue-50 rounded border border-blue-200">
                <h6 class="font-medium text-blue-700 mb-2">Options pour @{{ newSubField.type }}</h6>
                <div class="flex gap-2 mb-2">
                    <input v-model="currentSubFieldOption" type="text" placeholder="Option..."
                        @keyup.enter="addSubFieldOption" class="flex-1 px-2 py-1 border border-blue-300 rounded">
                    <button type="button" @click="addSubFieldOption"
                        class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div v-if="newSubField.options.length > 0" class="flex flex-wrap gap-1">
                    <span v-for="(opt, idx) in newSubField.options" :key="idx"
                        class="inline-flex items-center bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                        @{{ opt }}
                        <button type="button" @click="removeSubFieldOption(idx)"
                            class="ml-1 text-blue-600 hover:text-blue-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </span>
                </div>
            </div>
        </div>

        <div v-if="!newField.sub_fields || newField.sub_fields.length === 0"
            class="text-center py-6 text-gray-500 bg-gray-50 rounded border-2 border-dashed border-gray-300">
            <i class="fas fa-info-circle mr-2"></i>Aucun sous-champ configuré pour ce bloc
        </div>
    </div>
</div>
