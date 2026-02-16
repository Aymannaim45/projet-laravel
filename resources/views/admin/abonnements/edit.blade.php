@extends('layouts.admin')

@section('header', 'Modifier un Abonnement')

@section('content')
<!-- Edit Abonnement Form -->
<div class="admin-panel animate-fade-in-up">
    <div class="admin-panel-header">
        <span>Modifier l'Abonnement: {{ $abonnement->name }}</span>
    </div>
    <div class="admin-panel-content">
        <form method="POST" action="{{ route('admin.abonnements.update', $abonnement->id) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div>
                <h3 class="text-lg font-semibold text-gym-orange mb-4">Informations de Base</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-400 mb-2">
                            Nom de l'Abonnement <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $abonnement->name) }}"
                               required
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('name')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-400 mb-2">
                            Prix (DH) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               value="{{ old('price', $abonnement->price) }}"
                               required
                               step="0.01"
                               min="0"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('price')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-400 mb-2">
                            Durée <span class="text-red-500">*</span>
                        </label>
                        <select id="duration" 
                                name="duration" 
                                required
                                class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                            <option value="">Sélectionner une durée</option>
                            <option value="1 mois" {{ old('duration', $abonnement->duration_days == 30 ? '1 mois' : '') == '1 mois' ? 'selected' : '' }}>1 mois</option>
                            <option value="3 mois" {{ old('duration', $abonnement->duration_days == 90 ? '3 mois' : '') == '3 mois' ? 'selected' : '' }}>3 mois</option>
                            <option value="6 mois" {{ old('duration', $abonnement->duration_days == 180 ? '6 mois' : '') == '6 mois' ? 'selected' : '' }}>6 mois</option>
                            <option value="1 an" {{ old('duration', $abonnement->duration_days == 365 ? '1 an' : '') == '1 an' ? 'selected' : '' }}>1 an</option>
                            <option value="2 ans" {{ old('duration', $abonnement->duration_days == 730 ? '2 ans' : '') == '2 ans' ? 'selected' : '' }}>2 ans</option>
                        </select>
                        @error('duration')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="max_members" class="block text-sm font-medium text-gray-400 mb-2">
                            Nombre Maximum de Membres
                        </label>
                        <input type="number" 
                               id="max_members" 
                               name="max_members" 
                               value="{{ old('max_members', $abonnement->max_members) }}"
                               min="1"
                               class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">
                        @error('max_members')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div>
                <h3 class="text-lg font-semibold text-gym-orange mb-4">Caractéristiques</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-400 mb-2">
                            Description
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">{{ old('description', $abonnement->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="features" class="block text-sm font-medium text-gray-400 mb-2">
                            Services Inclus
                        </label>
                        <textarea id="features" 
                                  name="features" 
                                  rows="4"
                                  placeholder="• Accès illimité&#10;• Salle de sport&#10;• Cours collectifs&#10;• etc."
                                  class="w-full px-4 py-2 bg-gym-dark border border-gray-700 rounded-lg text-gray-900 placeholder-gray-400 focus:border-gym-orange focus:outline-none focus:text-gray-900">{{ old('features', $abonnement->features) }}</textarea>
                        @error('features')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div>
                <h3 class="text-lg font-semibold text-gym-orange mb-4">Statut</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="is_active" class="block text-sm font-medium text-gray-400 mb-2">
                            Actif
                        </label>
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', $abonnement->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-gym-orange bg-gym-dark border-gray-700 rounded focus:ring-gym-orange focus:ring-2">
                            <label for="is_active" class="ml-2 text-gray-300">
                                Activer cet abonnement
                            </label>
                        </div>
                        @error('is_active')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-700">
                <a href="{{ route('admin.abonnements.index') }}" class="gym-btn-secondary">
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
                        Mettre à Jour
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
