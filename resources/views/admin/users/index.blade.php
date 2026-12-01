<x-app-layout>
    <div class="w-full space-y-6">
        
        <!-- Messages Flash (Succès / Erreur) -->
        @if (session('success'))
            <div class="p-4 bg-green-50 text-green-800 border border-green-200 rounded-2xl text-[13.5px] font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-red-50 text-red-800 border border-red-200 rounded-2xl text-[13.5px] font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- Section Formulaire de création -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <div class="pb-4 mb-4 border-b border-slate-100">
                <h2 class="text-[16px] font-bold text-slate-900">Ajouter un utilisateur</h2>
                <p class="text-[13px] text-slate-500 mt-1">Créez un nouvel accès pour un Chef de Département (CD) ou un Administrateur (DA).</p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-start">
                @csrf
                
                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-medium text-slate-700">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8]">
                    @error('name') <span class="text-[12px] text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-medium text-slate-700">Adresse e-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8]">
                    @error('email') <span class="text-[12px] text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-medium text-slate-700">Mot de passe</label>
                    <input type="password" name="password" required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8]">
                    @error('password') <span class="text-[12px] text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-medium text-slate-700">Rôle</label>
                    <select name="role" id="role-select" required class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8]">
                        <option value="cd" @selected(old('role') === 'cd')>CD (Chef de filière)</option>
                        <option value="da" @selected(old('role') === 'da')>DA (Administrateur)</option>
                    </select>
                    @error('role') <span class="text-[12px] text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1.5" id="program-select-wrapper">
                    <label class="text-[13px] font-medium text-slate-700">Filière assignée</label>
                    <select name="program_id" class="w-full h-10 px-3 bg-white border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8]">
                        <option value="">Sélectionner une filière...</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>{{ $program->name }} ({{ $program->code }})</option>
                        @endforeach
                    </select>
                    @error('program_id') <span class="text-[12px] text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-5 mt-2">
                    <button type="submit" class="px-6 py-2.5 bg-[#1438B8] text-white rounded-lg font-semibold text-[13px] hover:bg-[#102E99] transition-colors shadow-sm">
                        Enregistrer l'utilisateur
                    </button>
                </div>
            </form>
        </section>

        <!-- Section Tableau des utilisateurs -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-[0_1px_4px_rgba(15,23,42,0.04)] p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <h1 class="text-[20px] font-bold text-slate-900 tracking-tight">
                        Comptes utilisateurs
                    </h1>
                    <p class="text-[13px] text-slate-500 mt-0.5">
                        Liste institutionnelle des accès autorisés et affectation des filières ({{ count($users) }} comptes).
                    </p>
                </div>
            </div>

            <div class="w-full overflow-x-auto mt-2">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[12px] font-semibold text-slate-700">
                            <th class="py-3.5 pr-4" scope="col">Nom complet</th>
                            <th class="py-3.5 px-4" scope="col">Adresse e-mail</th>
                            <th class="py-3.5 px-4" scope="col">Rôle</th>
                            <th class="py-3.5 px-4" scope="col">Filière assignée</th>
                            <th class="py-3.5 pl-4 text-right" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[13.5px]">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 pr-4 font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $user->name }}
                                </td>
                                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $user->email }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($user->isDa())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#EEF2FF] text-[#1438B8]">
                                            Directeur Académique
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[12px] font-medium bg-[#E0F2FE] text-[#0369A1]">
                                            Chef de filière
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-700 whitespace-nowrap">
                                    @if($user->program)
                                        <span class="font-medium">{{ $user->program->name }}</span>
                                        <span class="text-[12px] text-slate-400">({{ $user->program->code }})</span>
                                    @else
                                        <span class="text-slate-400 italic">Toutes filières (Global)</span>
                                    @endif
                                </td>
                                <td class="py-4 pl-4 text-right whitespace-nowrap">
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-md text-[12px] font-medium transition-colors">
                                                Supprimer
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1.5 text-slate-400 text-[12px] italic">
                                            Vous-même
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[13px] text-slate-400 italic">
                                    Aucun utilisateur répertorié.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Script pour masquer la filière si on choisit DA -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role-select');
            const programWrapper = document.getElementById('program-select-wrapper');

            function toggleProgramField() {
                if (roleSelect.value === 'da') {
                    programWrapper.style.display = 'none';
                } else {
                    programWrapper.style.display = 'flex';
                }
            }

            roleSelect.addEventListener('change', toggleProgramField);
            toggleProgramField(); // Exécuter au chargement
        });
    </script>
</x-app-layout>