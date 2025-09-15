<div v-else-if="question.type === 'bloc_information'" class="space-y-4">
    <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-200 mb-4">
        <h4 class="font-medium text-indigo-800 mb-2">
            <i class="fas fa-layer-group mr-2"></i>@{{ question.label }}
        </h4>
        <p class="text-sm text-indigo-700">
            <i class="fas fa-info-circle mr-2"></i>
            Vous pouvez ajouter plusieurs entrées pour cette section.
            Cliquez sur "Ajouter" pour créer une nouvelle entrée.
        </p>
    </div>

    <!-- Liste des blocs ajoutés -->
    <div v-for="(bloc, blocIndex) in responses[question.id].blocs" :key="blocIndex"
        class="bg-white p-4 rounded-lg border border-gray-300 shadow-sm">

        <div class="flex justify-between items-center mb-4">
            <h5 class="font-medium text-gray-800">
                <i class="fas fa-folder-open mr-2 text-indigo-600"></i>
                @{{ question.label }} #@{{ blocIndex + 1 }}
            </h5>
            <button type="button" @click="removeBlocInfo(question.id, blocIndex)"
                v-if="responses[question.id].blocs.length > 1"
                class="text-red-600 hover:text-red-800 p-2 rounded hover:bg-red-50 transition-colors">
                <i class="fas fa-trash"></i>
            </button>
        </div>

        <!-- Sous-champs du bloc -->
        <div class="grid grid-cols-1 gap-4">
            <div v-for="subField in question.sub_fields_array" :key="subField.label" class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">
                    @{{ subField.label }}
                    <span v-if="subField.obligation" class="text-red-500">*</span>
                </label>

                <!-- Sous-champ: Texte -->
                <div v-if="subField.type === 'texte'" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-font"></i>
                    </div>
                    <input type="text" v-model="bloc[subField.label]"
                        :name="'reponses[' + question.id + '][blocs][' + blocIndex + '][' + subField.label + ']'"
                        class="pl-10 w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        :required="subField.obligation">
                </div>

                <!-- Sous-champ: Email -->
                <div v-else-if="subField.type === 'email'" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <input type="email" v-model="bloc[subField.label]"
                        :name="'reponses[' + question.id + '][blocs][' + blocIndex + '][' + subField.label + ']'"
                        class="pl-10 w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        :required="subField.obligation">
                </div>

                <!-- Sous-champ: Zone de texte -->
                <div v-else-if="subField.type === 'long_texte'" class="relative">
                    <div class="absolute top-2 left-0 pl-3 flex items-start pointer-events-none text-gray-400">
                        <i class="fas fa-align-left"></i>
                    </div>
                    <textarea v-model="bloc[subField.label]"
                        :name="'reponses[' + question.id + '][blocs][' + blocIndex + '][' + subField.label + ']'"
                        class="pl-10 w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        rows="3" :required="subField.obligation"></textarea>
                </div>

                <!-- Sous-champ: Nombre -->
                <div v-else-if="subField.type === 'nombre'" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-hashtag"></i>
                    </div>
                    <input type="number" v-model.number="bloc[subField.label]"
                        :name="'reponses[' + question.id + '][blocs][' + blocIndex + '][' + subField.label + ']'"
                        class="pl-10 w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        :required="subField.obligation">
                </div>

                <!-- Sous-champ: Date -->
                <div v-else-if="subField.type === 'date'" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <input type="date" v-model="bloc[subField.label]"
                        :name="'reponses[' + question.id + '][blocs][' + blocIndex + '][' + subField.label + ']'"
                        class="pl-10 w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                        :required="subField.obligation">
                </div>

                <!-- Sous-champ: Liste déroulante -->
                <div v-else-if="subField.type === 'liste'" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-list"></i>
                    </div>
                    <select v-model="bloc[subField.label]"
                        :name="'reponses[' + question.id + '][blocs][' + blocIndex + '][' + subField.label + ']'"
                        class="pl-10 w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none"
                        :required="subField.obligation">
                        <option value="">Sélectionnez une option...</option>
                        <option v-for="option in subField.options" :key="option" :value="option">
                            @{{ option }}
                        </option>
                    </select>
                </div>

                <!-- Sous-champ: Choix multiple -->
                <div v-else-if="subField.type === 'choix_multiple'" class="space-y-2">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <label v-for="option in subField.options" :key="option"
                            class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                            <input type="checkbox" :value="option" v-model="bloc[subField.label + '_selected']"
                                class="mr-3 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">@{{ option }}</span>
                        </label>
                    </div>
                    <input type="hidden"
                        :name="'reponses[' + question.id + '][blocs][' + blocIndex + '][' + subField.label + ']'"
                        :value="(bloc[subField.label + '_selected'] || []).join(', ')">
                </div>
            </div>
        </div>
    </div>

    <!-- Bouton pour ajouter un nouveau bloc -->
    <button type="button" @click="addBlocInfo(question.id)"
        class="w-full py-3 px-4 border-2 border-dashed border-indigo-300 text-indigo-600 rounded-lg hover:border-indigo-400 hover:bg-indigo-50 transition-colors">
        <i class="fas fa-plus mr-2"></i>Ajouter un(e) @{{ question.label.toLowerCase() }}
    </button>

    <!-- Résumé des blocs ajoutés -->
    <div v-if="responses[question.id].blocs.length > 0" class="p-3 bg-green-50 rounded-lg border border-green-200">
        <p class="text-sm font-medium text-green-800 mb-2">
            <i class="fas fa-check-circle mr-2"></i>@{{ responses[question.id].blocs.length }}
            @{{ question.label.toLowerCase() }}(s) ajouté(s)
        </p>
    </div>
</div>
