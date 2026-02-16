@extends('layouts.admin')

@section('title', 'Détails Abonnement')

@section('content')
<div class="admin-panel animate-fade-in-up">
    <div class="admin-panel-header">
        <div class="flex justify-between items-center">
            <span>Détails de l'Abonnement</span>
            <div class="flex gap-2">
                <a href="{{ route('admin.abonnements.index') }}" class="text-gray-400 hover:text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7l-7-7" />
                    </svg>
                    Retour
                </a>
                <a href="{{ route('admin.abonnements.edit', $abonnement->id) }}" class="gym-btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2H5a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-4a1 1 0 01-1-1H7a1 1 0 01-1 1v4a1 1 0 011 1h5a1 1 0 001-1v-4zM12 5l8 8m0 0l-8-8" />
                    </svg>
                    Modifier
                </a>
            </div>
        </div>
    </div>

    <div class="admin-panel-content">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Basic Information -->
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gym-orange mb-4">Informations de Base</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Nom de l'Abonnement:</span>
                            <span class="text-white font-semibold">{{ $abonnement->name }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-400">Prix:</span>
                            <span class="text-white font-semibold">{{ number_format($abonnement->price, 0, '.', ' ') }} DH</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-400">Durée:</span>
                            <span class="text-white font-semibold">
                                @if($abonnement->duration_days == 30)
                                    1 mois
                                @elseif($abonnement->duration_days == 90)
                                    3 mois
                                @elseif($abonnement->duration_days == 180)
                                    6 mois
                                @elseif($abonnement->duration_days == 365)
                                    1 an
                                @elseif($abonnement->duration_days == 730)
                                    2 ans
                                @else
                                    {{ $abonnement->duration_days }} jours
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-400">Nombre Maximum de Membres:</span>
                            <span class="text-white font-semibold">{{ $abonnement->max_members ?? 'Illimité' }}</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-400">Statut:</span>
                            <span class="text-white font-semibold">
                                @if($abonnement->is_active)
                                    <span class="admin-badge admin-badge-success">Actif</span>
                                @else
                                    <span class="admin-badge admin-badge-danger">Inactif</span>
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-400">Créé le:</span>
                            <span class="text-white font-semibold">{{ $abonnement->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features & Description -->
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gym-orange mb-4">Description</h3>
                    <div class="bg-gym-dark border border-gray-700 rounded-lg p-4">
                        <p class="text-gray-300">{{ $abonnement->description ?? 'Aucune description disponible' }}</p>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold text-gym-orange mb-4">Services Inclus</h3>
                    <div class="bg-gym-dark border border-gray-700 rounded-lg p-4">
                        <div class="text-gray-300 whitespace-pre-line">{{ $abonnement->features ?? 'Aucun service spécifié' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
