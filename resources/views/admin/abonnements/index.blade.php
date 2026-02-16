@extends('layouts.admin')

@section('content')
<!-- Search and Actions -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 animate-fade-in-up">
    <div class="flex-1 max-w-md">
        <input type="text" 
               placeholder="Rechercher un abonnement..." 
               class="admin-search w-full">
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.abonnements.create') }}" class="gym-btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nouvel abonnement
        </a>
    </div>
</div>

<!-- Abonnements Table -->
<div class="admin-panel animate-fade-in-up animate-delay-200">
    <div class="admin-panel-header">
        <div class="flex justify-between items-center">
            <span>Liste des Abonnements</span>
            <span class="text-sm text-gray-400">Total: {{ $abonnements->count() ?? 0 }} abonnements</span>
        </div>
    </div>
    <div class="admin-panel-content">
        @if(isset($abonnements) && $abonnements->count() > 0)
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Durée</th>
                            <th>Statut</th>
                            <th>Créé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($abonnements as $abonnement)
                        <tr>
                            <td>
                                <span class="font-medium">{{ $abonnement->name }}</span>
                            </td>
                            <td>
                                <span class="text-gym-orange font-semibold">{{ number_format($abonnement->price, 0, '.', ' ') }} DH</span>
                            </td>
                            <td>
                                @if($abonnement->duration_days)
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
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($abonnement->is_active ?? true)
                                    <span class="admin-badge admin-badge-success">Actif</span>
                                @else
                                    <span class="admin-badge admin-badge-danger">Inactif</span>
                                @endif
                            </td>
                            <td>{{ $abonnement->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.abonnements.show', $abonnement->id) }}" class="text-gym-orange hover:text-gym-orange-dark">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.abonnements.edit', $abonnement->id) }}" class="text-gray-400 hover:text-gym-orange">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.abonnements.destroy', $abonnement->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet abonnement?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-500">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if(isset($abonnements) && method_exists($abonnements, 'links'))
                <div class="flex justify-between items-center mt-6">
                    <div class="text-sm text-gray-400">
                        Affichage de {{ $abonnements->firstItem() ?? 0 }} à {{ $abonnements->lastItem() ?? 0 }} sur {{ $abonnements->total() }} résultats
                    </div>
                    <div class="flex gap-2">
                        {{ $abonnements->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-400 mb-2">Aucun abonnement trouvé</h3>
                <p class="text-gray-500 mb-6">Commencez par créer votre premier abonnement</p>
                <a href="{{ route('admin.abonnements.create') }}" class="gym-btn-primary">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Nouvel abonnement
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
