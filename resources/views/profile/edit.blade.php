<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg mb-6">
    <h2 class="text-lg font-medium text-gray-900 mb-4">
        Informations de l'utilisateur
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Nom -->
        <div>
            <p class="text-sm text-gray-500">Nom complet</p>
            <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
        </div>
        
        <!-- Email -->
        <div>
            <p class="text-sm text-gray-500">Adresse e-mail</p>
            <p class="font-semibold text-gray-900">{{ Auth::user()->email }}</p>
        </div>

        <!-- Rôle -->
        <div>
            <p class="text-sm text-gray-500">Rôle dans le système</p>
            @if(Auth::user()->isDa())
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-sm font-medium bg-blue-100 text-blue-800">
                    Direction Académique (DA)
                </span>
            @else
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-sm font-medium bg-green-100 text-green-800">
                    Chef de Département (CD)
                </span>
            @endif
        </div>

        <!-- Filière -->
        <div>
            <p class="text-sm text-gray-500">Filière rattachée</p>
            <p class="font-semibold text-gray-900">
                @if(Auth::user()->program)
                    {{ Auth::user()->program->name }} ({{ Auth::user()->program->code }})
                @else
                    <span class="text-gray-400 italic">Accès global (Toutes les filières)</span>
                @endif
            </p>
        </div>
    </div>
</div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
