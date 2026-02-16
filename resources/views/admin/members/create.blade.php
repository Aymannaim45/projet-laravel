@extends('layouts.admin')

@section('header', 'Ajouter un Membre')

@section('content')
<!-- Create Member Form -->
<div class="admin-panel animate-fade-in-up">
    <div class="admin-panel-header">
        <span>Ajouter un Nouveau Membre</span>
    </div>
    <div class="admin-panel-content">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-500/20 border border-green-500/30 text-green-400 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-500/20 border border-red-500/30 text-red-400 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.members.store') }}" class="space-y-6">
            @csrf
            
            <!-- Personal Information -->
            <div>
                <h3 class="text-lg font-semibold text-gym-orange mb-4">Informations Personnelles</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-400 mb-2">
                            Nom Complet <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               required
                               placeholder="Entrez le nom complet"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('name')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-400 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               required
                               placeholder="Entrez l'adresse email"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('email')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="telephone" class="block text-sm font-medium text-gray-400 mb-2">
                            Téléphone
                        </label>
                        <input type="tel" 
                               id="telephone" 
                               name="telephone" 
                               value="{{ old('telephone') }}"
                               placeholder="Entrez le numéro de téléphone"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('telephone')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="cin" class="block text-sm font-medium text-gray-400 mb-2">
                            CIN
                        </label>
                        <input type="text" 
                               id="cin" 
                               name="cin" 
                               value="{{ old('cin') }}"
                               placeholder="Entrez le numéro CIN"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('cin')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-400 mb-2">
                            Adresse
                        </label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3"
                                  placeholder="Entrez l'adresse"
                                  class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-gray-400 mb-2">
                            Date de Naissance
                        </label>
                        <input type="date" 
                               id="date_of_birth" 
                               name="date_of_birth" 
                               value="{{ old('date_of_birth') }}"
                               placeholder="Entrez la date de naissance"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('date_of_birth')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Membership Information -->
            <div>
                <h3 class="text-lg font-semibold text-gym-orange mb-4">Information d'Abonnement</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-400 mb-2">
                            Statut
                        </label>
                        <select id="status" 
                                name="status" 
                                class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Actif</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                        </select>
                        @error('status')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Password Information -->
            <div>
                <h3 class="text-lg font-semibold text-gym-orange mb-4">Mot de passe</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-400 mb-2">
                            Mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               value="{{ old('password') }}"
                               required
                               placeholder="Entrez le mot de passe"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('password')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-400 mb-2">
                            Confirmer le mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               value="{{ old('password_confirmation') }}"
                               required
                               placeholder="Confirmer le mot de passe"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-700">
                <a href="{{ route('admin.members.index') }}" class="gym-btn-secondary">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Annuler
                </a>
                <div class="flex gap-3">
                    <button type="reset" class="gym-btn-secondary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Réinitialiser
                    </button>
                    <button type="submit" class="gym-btn-primary">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Créer le Membre
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
