<x-guest-layout>
    <div class="flex flex-col items-center w-full max-w-[420px] gap-6">
        <!-- Brand & Logo -->
        <div class="flex flex-col items-center gap-3 text-center">
            <img
                src="{{ asset('images/logo-eneam.png') }}"
                alt="Logo de l'ENEAM"
                class="w-28 h-28 object-contain mix-blend-multiply select-none"
                width="112"
                height="112"
            >
            <div class="inline-flex items-center gap-2 text-[22px] font-bold tracking-tight text-slate-900">
                <svg class="w-6 h-6 text-[#1438B8]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h3m4 4H8a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V18a2 2 0 01-2 2z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 8v11a2 2 0 002 2h9"></path>
                </svg>
                <span>ENEAM <span class="text-[#1438B8]">PV</span></span>
            </div>
        </div>

        <!-- Card -->
        <div class="w-full bg-white rounded-2xl border border-slate-200/80 shadow-[0_2px_10px_rgba(15,23,42,0.04)] p-6 sm:p-8 space-y-6">
            <div class="text-center">
                <h1 class="text-[24px] font-bold text-slate-900 tracking-tight">
                    Connexion
                </h1>
                <p class="mt-1 text-[13px] text-slate-500">
                    Archives des procès-verbaux de délibération de l'ENEAM
                </p>
            </div>

            <x-auth-session-status class="w-full" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4 w-full">
                @csrf

                <!-- Adresse e-mail -->
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-[13px] font-medium text-slate-700">
                        Adresse e-mail
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="prenom.nom@eneam.bj"
                        class="w-full h-11 px-3.5 bg-white border border-slate-200 rounded-xl text-[14px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors @error('email') border-red-500 @enderror"
                    >
                    <x-input-error :messages="$errors->get('email')" class="text-[12px]" />
                </div>

                <!-- Mot de passe -->
                <div class="flex flex-col gap-1.5" x-data="{ show: false }">
                    <label for="password" class="text-[13px] font-medium text-slate-700">
                        Mot de passe
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            :type="show ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="w-full h-11 pl-3.5 pr-24 bg-white border border-slate-200 rounded-xl text-[14px] text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1438B8]/20 focus:border-[#1438B8] transition-colors @error('password') border-red-500 @enderror"
                        >
                        <button
                            type="button"
                            @click="show = !show"
                            aria-label="Afficher le mot de passe"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] font-medium text-slate-500 hover:text-[#1438B8] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1438B8] rounded transition-colors cursor-pointer"
                            x-text="show ? 'Masquer' : 'Afficher'"
                        ></button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="text-[12px]" />
                </div>

                <!-- Se souvenir de moi -->
                <div class="flex items-center gap-2 pt-0.5">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="w-4 h-4 rounded border-slate-300 text-[#1438B8] focus:ring-[#1438B8] cursor-pointer"
                    >
                    <label for="remember_me" class="text-[13px] text-slate-600 cursor-pointer select-none">
                        Se souvenir de moi
                    </label>
                </div>

                <!-- Bouton Se connecter -->
                <button
                    type="submit"
                    class="w-full h-11 mt-1 bg-[#1438B8] hover:bg-[#102E99] text-white font-semibold text-[14px] rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1438B8] transition-colors cursor-pointer shadow-xs"
                >
                    Se connecter
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
