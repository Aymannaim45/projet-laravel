@extends('layouts.admin')

@section('content')
<!-- Search and Actions -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 animate-fade-in-up">
    <div class="flex-1 max-w-md">
        <form method="GET" action="{{ route('admin.payments.index') }}">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') ?? '' }}" 
                   placeholder="Rechercher un paiement..." 
                   class="admin-search w-full">
        </form>
    </div>
    <div class="flex gap-3">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="flex gap-2">
            <input type="date" 
                   name="date" 
                   value="{{ request('date') ?? '' }}" 
                   placeholder="Filtrer par date"
                   class="admin-input admin-input-sm">
            <button type="submit" class="gym-btn-secondary gym-btn-sm">
                Filtrer
            </button>
        </form>
    </div>
</div>

<!-- Payments Table -->
<div class="admin-panel animate-fade-in-up animate-delay-200">
    <div class="admin-panel-header">
        <div class="flex justify-between items-center">
            <span>Liste des Paiements</span>
            <span class="text-sm text-gray-400">Total: {{ $payments->count() ?? 0 }} paiements</span>
        </div>
    </div>
    <div class="admin-panel-content">
        @if(isset($payments) && $payments->count() > 0)
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Membre</th>
                            <th>Abonnement</th>
                            <th>Montant</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                        <tr>
                            <td>
                                <span class="font-medium">{{ $payment->user->name ?? 'N/A' }}</span>
                            </td>
                            <td>{{ $payment->abonnement->name ?? 'N/A' }}</td>
                            <td>
                                <span class="text-gym-orange font-semibold">{{ number_format($payment->amount ?? $payment->abonnement->price ?? 0, 0, '.', ' ') }} DH</span>
                            </td>
                            <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($payment->status === 'completed' || $payment->status === 'PAID' || $payment->status === 'PAYÉ')
                                    <span class="admin-badge admin-badge-success">Payé</span>
                                @else
                                    <span class="admin-badge admin-badge-warning">En attente</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="text-gym-orange hover:text-gym-orange-dark">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.payments.destroy', $payment->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement?')">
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
            @if(isset($payments) && method_exists($payments, 'links'))
                <div class="flex justify-between items-center mt-6">
                    <div class="text-sm text-gray-400">
                        Affichage de {{ $payments->firstItem() ?? 0 }} à {{ $payments->lastItem() ?? 0 }} sur {{ $payments->total() }} résultats
                    </div>
                    <div class="flex gap-2">
                        {{ $payments->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-400 mb-2">Aucun paiement trouvé</h3>
                <p class="text-gray-500 mb-6">Aucun paiement n'a été enregistré pour le moment</p>
            </div>
        @endif
    </div>
</div>
@endsection
