<x-app-layout>
    <div class="max-w-[980px] mx-auto w-full space-y-6">
        <!-- Back Navigation & Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a
                    href="{{ route('pvs.index') }}"
                    class="inline-flex items-center gap-1.5 text-[13px] font-medium text-slate-500 hover:text-[#1438B8] transition-colors mb-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Retour à la liste des PV</span>
                </a>
                <h1 class="text-[22px] font-bold text-slate-900 tracking-tight">
                    Ajouter des procès-verbaux
                </h1>
                <p class="text-[13px] text-slate-500 mt-0.5">
                    Enregistrez les informations communes puis déposez vos fichiers scannés par classe.
                </p>
            </div>
        </div>

        <!-- Global Errors Notification -->
        @if ($errors->any())
            <div class="p-4 bg-red-50 text-red-800 border border-red-200 rounded-2xl text-[13px]">
                <div class="font-semibold mb-1">Veuillez corriger les erreurs ci-dessous :</div>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('pvs.store') }}"
            enctype="multipart/form-data"
            class="space-y-6"
            id="pv-create-form"
        >
            @csrf

            <!-- Section 1 : Informations académiques communes -->
            <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 space-y-5">
                <div class="pb-3 border-b border-slate-100 flex items-center justify-between gap-2">
                    <h2 class="text-[15px] font-bold text-slate-900">
                        01. Contexte académique
                    </h2>
                    <span class="text-[12px] text-slate-400">Champs communs à tout le lot</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Année académique -->
                    <div class="flex flex-col gap-1.5">
                        <label for="academic_year_id" class="text-[13px] font-medium text-slate-700">
                            Année académique <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="academic_year_id"
                            id="academic_year_id"
                            required
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                            <option value="">Sélectionner une session...</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" @selected(old('academic_year_id') == $year->id || ($loop->first && !old('academic_year_id')))>
                                    {{ $year->label }} @if($year->is_active)(Session en cours)@endif
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('academic_year_id')" class="mt-1" />
                    </div>

                    <!-- Filière -->
                    <div class="flex flex-col gap-1.5">
                        <label for="program_id" class="text-[13px] font-medium text-slate-700">
                            Filière <span class="text-red-500">*</span>
                        </label>
                        @if(Auth::user()->isDa())
                            <select
                                name="program_id"
                                id="program_id"
                                required
                                class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                            >
                                <option value="">Sélectionner une filière...</option>
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" @selected(old('program_id') == $prog->id) data-code="{{ $prog->code }}">
                                        {{ $prog->name }} ({{ $prog->code }})
                                    </option>
                                @endforeach
                            </select>
                        @else
                            @php
                                $userProg = $programs->firstWhere('id', Auth::user()->program_id);
                            @endphp
                            <div class="h-10 px-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 text-[13px] flex items-center justify-between">
                                <span class="font-medium">{{ $userProg?->name ?? 'Filière assignée' }} ({{ $userProg?->code }})</span>
                                <span class="text-[11.5px] text-slate-400">Filière automatique</span>
                            </div>
                            <input type="hidden" name="program_id" id="program_id" value="{{ Auth::user()->program_id }}" data-code="{{ $userProg?->code }}">
                        @endif
                        <x-input-error :messages="$errors->get('program_id')" class="mt-1" />
                    </div>

                    <!-- Niveau -->
                    <div class="flex flex-col gap-1.5">
                        <label for="level_id" class="text-[13px] font-medium text-slate-700">
                            Niveau <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="level_id"
                            id="level_id"
                            required
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                            <option value="">Sélectionner un niveau...</option>
                            @foreach($levels as $lvl)
                                <option value="{{ $lvl->id }}" @selected(old('level_id') == $lvl->id) data-code="{{ $lvl->code }}">
                                    {{ $lvl->name }} ({{ $lvl->code }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('level_id')" class="mt-1" />
                    </div>


                    <!-- Date de délibération -->
                    <div class="flex flex-col gap-1.5">
                        <label for="deliberation_date" class="text-[13px] font-medium text-slate-700">
                            Date de délibération <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="date"
                            name="deliberation_date"
                            id="deliberation_date"
                            required
                            value="{{ old('deliberation_date', date('Y-m-d')) }}"
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                        <x-input-error :messages="$errors->get('deliberation_date')" class="mt-1" />
                    </div>

                    <!-- Spécialité (uniquement IG L3) -->
                    <div class="flex flex-col gap-1.5" id="specialty-wrapper" style="display:none;">
                        <label for="specialty" class="text-[13px] font-medium text-slate-700">
                            Spécialité <span class="text-[12px] text-slate-400 font-normal">(Optionnelle / IG L3)</span>
                        </label>
                        <select
                            name="specialty"
                            id="specialty"
                            class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors cursor-pointer"
                        >
                            <option value="">Aucune spécialité (tronc commun)</option>
                            @foreach($specialties as $sp)
                                <option value="{{ $sp }}" @selected(old('specialty') === $sp)>{{ $sp }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('specialty')" class="mt-1" />
                    </div>
                </div>
            </section>

            <!-- Section 2 : Fichiers scannés & assignation de classe -->
            <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6 space-y-5">
                <div class="pb-3 border-b border-slate-100 flex items-center justify-between gap-2">
                    <h2 class="text-[15px] font-bold text-slate-900">
                        02. Dépôt des procès-verbaux
                    </h2>
                    <span class="text-[12px] text-slate-400">PDF, JPG ou PNG (max 5 Mo)</span>
                </div>

                <!-- Datalist dynamique des vraies classes suggérées -->
                <datalist id="classes-suggestions"></datalist>

                <!-- Drag and drop zone -->
                <div
                    id="drop-zone"
                    class="relative w-full border-2 border-dashed border-slate-200 hover:border-[#1438B8] rounded-2xl p-8 flex flex-col items-center justify-center text-center cursor-pointer transition-colors bg-slate-50/70 hover:bg-[#EEF2FF]/30"
                    onclick="document.getElementById('file-picker').click()"
                >
                    <input
                        type="file"
                        id="file-picker"
                        multiple
                        accept=".pdf,.png,.jpg,.jpeg"
                        class="hidden"
                        onchange="handleSelectedFiles(this.files)"
                    >
                    <div class="w-12 h-12 rounded-2xl bg-[#EEF2FF] flex items-center justify-center mb-3 text-[#1438B8]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                    </div>
                    <p class="text-[14px] text-slate-800 font-semibold">
                        Glissez vos fichiers ici ou <span class="text-[#1438B8] underline">cliquez pour les choisir</span>
                    </p>
                    <p class="text-[12px] text-slate-500 mt-1">
                        PDF, JPG ou PNG, 5 Mo maximum par fichier
                    </p>
                </div>

                <!-- Selected items container -->
                <div id="items-section" class="space-y-3 pt-1 hidden">
                    <div class="flex items-center justify-between pb-1">
                        <span class="text-[13px] text-slate-800 font-semibold" id="items-counter">Fichiers sélectionnés (0)</span>
                        <span class="text-[12px] text-slate-500">Assignez une classe à chaque document</span>
                    </div>

                    <div id="items-list" class="space-y-3">
                        <!-- Dynamically injected item rows -->
                    </div>
                </div>

                <x-input-error :messages="$errors->get('items')" class="mt-1" />
            </section>

            <!-- Submit action bar -->
            <div class="flex items-center justify-end gap-3">
                <a
                    href="{{ route('pvs.index') }}"
                    class="px-5 py-2.5 bg-[#E5E7EB]/80 hover:bg-[#E5E7EB] text-slate-700 font-medium text-[13px] rounded-lg transition-colors"
                >
                    Annuler
                </a>
                <button
                    type="submit"
                    id="submit-btn"
                    class="px-6 py-2.5 bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[13px] rounded-lg inline-flex items-center gap-2 transition-colors cursor-pointer shadow-2xs"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Enregistrer et soumettre le lot</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Client-side script for Drag & Drop and Dynamic Inputs -->
    <script>
        let filesList = [];
        const userClassNames = {};

        const dropZone = document.getElementById('drop-zone');
        const itemsSection = document.getElementById('items-section');
        const itemsList = document.getElementById('items-list');
        const itemsCounter = document.getElementById('items-counter');

        function getSuggestedClasses() {
            const levelSelect = document.getElementById('level_id');
            const levelCode = levelSelect ? (levelSelect.options[levelSelect.selectedIndex]?.getAttribute('data-code') || '') : '';

            let programCode = '';
            const programSelect = document.getElementById('program_id');
            if (programSelect) {
                if (programSelect.tagName === 'SELECT') {
                    programCode = programSelect.options[programSelect.selectedIndex]?.getAttribute('data-code') || '';
                } else {
                    programCode = programSelect.getAttribute('data-code') || '';
                }
            }

            const specialtySelect = document.getElementById('specialty');
            const specialtyVal = specialtySelect ? specialtySelect.value : '';

            if (!levelCode || !programCode) return [];

            let prefix = levelCode + ' ' + programCode;
            if (specialtyVal) {
                prefix += '-' + specialtyVal;
            }

            return [prefix + ' A', prefix + ' B', prefix + ' C', prefix + ' D'];
        }

        function updateSuggestionsDatalist() {
            const datalist = document.getElementById('classes-suggestions');
            if (!datalist) return;
            const suggestions = getSuggestedClasses();
            datalist.innerHTML = suggestions.map(s => `<option value="${s}"></option>`).join('');

            const placeholderText = suggestions.length > 0 ? `Ex. ${suggestions[0]}` : 'Ex. L3 IG-ARI A';
            document.querySelectorAll('.class-name-input').forEach(input => {
                input.placeholder = placeholderText;
            });
        }

        function getSelectedCode(el) {
            if (!el) return '';
            if (el.tagName === 'SELECT') {
                return el.options[el.selectedIndex]?.getAttribute('data-code') || '';
            }
            return el.getAttribute('data-code') || '';
        }

        function toggleSpecialtyVisibility() {
            const programEl = document.getElementById('program_id');
            const levelEl = document.getElementById('level_id');
            const wrapper = document.getElementById('specialty-wrapper');
            const specialtySelect = document.getElementById('specialty');

            if (!wrapper) return;

            const programCode = getSelectedCode(programEl);
            const levelCode = getSelectedCode(levelEl);
            const isIgL3 = programCode === 'IG' && levelCode === 'L3';

            wrapper.style.display = isIgL3 ? '' : 'none';
            if (!isIgL3 && specialtySelect) {
                specialtySelect.value = '';
            }
        }

        document.getElementById('level_id')?.addEventListener('change', () => {
            toggleSpecialtyVisibility();
            updateSuggestionsDatalist();
        });
        document.getElementById('program_id')?.addEventListener('change', () => {
            toggleSpecialtyVisibility();
            updateSuggestionsDatalist();
        });
        document.getElementById('specialty')?.addEventListener('change', updateSuggestionsDatalist);

        toggleSpecialtyVisibility();
        updateSuggestionsDatalist();

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('border-[#1438B8]', 'bg-[#EEF2FF]/50');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('border-[#1438B8]', 'bg-[#EEF2FF]/50');
            }, false);
        });

        dropZone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            if (dt && dt.files && dt.files.length > 0) {
                handleSelectedFiles(dt.files);
            }
        });

        function handleSelectedFiles(files) {
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const already = filesList.some(f => f.name === file.name && f.size === file.size);
                if (!already) {
                    filesList.push(file);
                }
            }
            renderItems();
        }

        function removeFileIndex(index) {
            const removedFile = filesList[index];
            if (removedFile) {
                delete userClassNames[removedFile.name];
            }
            filesList.splice(index, 1);
            renderItems();
        }

        function renderItems() {
            itemsList.innerHTML = '';

            if (filesList.length === 0) {
                itemsSection.classList.add('hidden');
                itemsCounter.textContent = 'Fichiers sélectionnés (0)';
                return;
            }

            itemsSection.classList.remove('hidden');
            itemsCounter.textContent = `Fichiers sélectionnés (${filesList.length})`;

            const suggestions = getSuggestedClasses();
            const placeholderText = suggestions.length > 0 ? `Ex. ${suggestions[0]}` : 'Ex. L3 IG-ARI A';
            updateSuggestionsDatalist();

            filesList.forEach((file, index) => {
                const row = document.createElement('div');
                row.className = 'flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/70 border border-slate-200 rounded-xl p-3.5 transition-colors';

                const fileSizeStr = file.size > 1048576
                    ? (file.size / 1048576).toFixed(1) + ' Mo'
                    : (file.size / 1024).toFixed(0) + ' Ko';

                const existingName = userClassNames[file.name] || '';

                row.innerHTML = `
                    <div class="flex items-center gap-3 min-w-0 sm:w-5/12">
                        <div class="w-9 h-9 rounded-lg bg-[#EEF2FF] text-[#1438B8] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[13px] font-semibold text-slate-900 truncate" title="${file.name}">${file.name}</p>
                            <p class="text-[11.5px] text-slate-500">${fileSizeStr} • Document prêt</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:w-5/12">
                        <label class="text-[12px] font-medium text-slate-600 whitespace-nowrap" for="class_name_${index}">Classe <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            id="class_name_${index}"
                            name="items[${index}][class_name]"
                            list="classes-suggestions"
                            value="${existingName}"
                            oninput="userClassNames['${file.name}'] = this.value"
                            required
                            maxlength="100"
                            placeholder="${placeholderText}"
                            class="class-name-input w-full h-9 px-3 bg-white border border-slate-200 rounded-lg text-[13px] text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors"
                        >
                    </div>

                    <div class="sm:w-2/12 flex sm:justify-end">
                        <button
                            type="button"
                            onclick="removeFileIndex(${index})"
                            class="inline-flex items-center gap-1.5 text-[12px] font-medium text-slate-500 hover:text-red-600 transition-colors px-3 py-1.5 rounded-full border border-slate-200 hover:border-red-200 hover:bg-red-50 cursor-pointer"
                            title="Retirer ce fichier"
                        >
                            <span>Retirer</span>
                        </button>
                    </div>
                `;

                const fileInput = document.createElement('input');
                fileInput.type = 'file';
                fileInput.name = `items[${index}][file]`;
                fileInput.className = 'hidden';

                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;

                row.appendChild(fileInput);
                itemsList.appendChild(row);
            });
        }
    </script>
</x-app-layout>
