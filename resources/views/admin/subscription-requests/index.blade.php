@extends('layouts.admin')

@section('content')
<!-- Search and Actions -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 animate-fade-in-up">
    <div class="flex-1 max-w-md">
        <form method="GET" action="{{ route('admin.subscription-requests.index') }}">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') ?? '' }}" 
                   placeholder="Rechercher une demande..." 
                   class="admin-search w-full">
        </form>
    </div>
    <div class="flex gap-3">
        <form method="POST" action="{{ route('admin.subscription-requests.approve-all') }}">
            @csrf
            <button type="submit" class="gym-btn-primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Approuver tout
            </button>
        </form>
    </div>
</div>

<!-- Requests Table -->
<div class="admin-panel animate-fade-in-up animate-delay-200">
    <div class="admin-panel-header">
        <div class="flex justify-between items-center">
            <span>Demandes d'Abonnement</span>
            <span class="text-sm text-gray-400">Total: {{ $requests->count() ?? 0 }} demandes</span>
        </div>
    </div>
    <div class="admin-panel-content">
        @if(isset($requests) && $requests->count() > 0)
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Membre</th>
                            <th>Abonnement</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                        <tr>
                            <td>
                                <span class="font-medium">{{ $request->user->name ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="text-gym-orange font-semibold">{{ $request->abonnement->name ?? 'N/A' }}</span>
                            </td>
                            <td>{{ $request->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if($request->status === 'accepted')
                                    <span class="admin-badge admin-badge-success">Accepté</span>
                                @elseif($request->status === 'rejected')
                                    <span class="admin-badge admin-badge-danger">Rejeté</span>
                                @elseif($request->status === 'cancelled')
                                    <span class="admin-badge admin-badge-secondary">Annulé</span>
                                @else
                                    <span class="admin-badge admin-badge-warning">En attente</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions">
                                    @if($request->status === 'pending')
                                        <form method="POST" action="{{ route('admin.subscription-requests.accept', $request->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-green-500 hover:text-green-600" title="Accepter">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.subscription-requests.reject', $request->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-red-500 hover:text-red-600" title="Rejeter">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </form>
                                    @elseif($request->status === 'accepted')
                                        <form method="POST" action="{{ route('admin.subscription-requests.destroy', $request->id) }}" 
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette demande acceptée?')" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-600" title="Supprimer">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if(isset($requests) && method_exists($requests, 'links'))
                <div class="flex justify-between items-center mt-6">
                    <div class="text-sm text-gray-400">
                        Affichage de {{ $requests->firstItem() ?? 0 }} à {{ $requests->lastItem() ?? 0 }} sur {{ $requests->total() }} résultats
                    </div>
                    <div class="flex gap-2">
                        {{ $requests->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012 2h2a2 2 0 012-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-400 mb-2">Aucune demande trouvée</h3>
                <p class="text-gray-500 mb-6">Aucune demande d'abonnement n'a été reçue pour le moment</p>
            </div>
        @endif
    </div>
</div>
@endsection
