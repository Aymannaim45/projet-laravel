@extends('layouts.admin')

@section('header', 'Tableau de Bord')

@section('content')
<!-- KPI Cards -->
<div class="admin-kpi-grid animate-fade-in-up">
    <a href="{{ route('admin.members.index') }}" class="admin-kpi-card">
        <div class="admin-kpi-content">
            <div class="admin-kpi-title">Total Membres</div>
            <div class="admin-kpi-number">{{ $totalMembers }}</div>
        </div>
        <div class="admin-kpi-icon">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
    </a>

    <a href="{{ route('admin.abonnements.index') }}" class="admin-kpi-card">
        <div class="admin-kpi-content">
            <div class="admin-kpi-title">Total Abonnements</div>
            <div class="admin-kpi-number">{{ $totalAbonnements }}</div>
        </div>
        <div class="admin-kpi-icon">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </a>

    <a href="{{ route('admin.payments.index') }}" class="admin-kpi-card">
        <div class="admin-kpi-content">
            <div class="admin-kpi-title">Revenu Total</div>
            <div class="admin-kpi-number">{{ number_format($totalRevenue, 0, '.', ' ') }} DH</div>
        </div>
        <div class="admin-kpi-icon">
            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
    </a>
</div>

<!-- Panels Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Latest Members -->
    <div class="admin-panel animate-fade-in-up animate-delay-200">
        <div class="admin-panel-header">Derniers Membres Ajoutés</div>
        <div class="admin-panel-content">
            @forelse($latestMembers as $member)
                <div class="flex items-center justify-between py-3 border-b border-gray-700 last:border-b-0">
                    <div>
                        <div class="font-medium text-white">{{ $member->name }}</div>
                        <div class="text-sm text-gray-400">{{ $member->email }}</div>
                    </div>
                    <div class="admin-badge admin-badge-success">
                        {{ $member->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-400">Aucun membre trouvé</div>
            @endforelse
            <a href="{{ route('admin.members.index') }}" class="gym-btn-secondary gym-btn-sm mt-4">
                Voir tous les membres
            </a>
        </div>
    </div>

    <!-- Latest Messages -->
    <div class="admin-panel animate-fade-in-up animate-delay-300">
        <div class="admin-panel-header">Derniers Messages</div>
        <div class="admin-panel-content">
            @forelse($latestMessages as $message)
                <div class="flex items-center justify-between py-3 border-b border-gray-700 last:border-b-0">
                    <div>
                        <div class="font-medium text-white">{{ $message->name }}</div>
                        <div class="text-sm text-gray-400">{{ $message->subject }}</div>
                    </div>
                    <div class="admin-badge admin-badge-warning">
                        {{ $message->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-400">Aucun message trouvé</div>
            @endforelse
            <a href="{{ route('admin.messages.index') }}" class="gym-btn-secondary gym-btn-sm mt-4">
                Voir tous les messages
            </a>
        </div>
    </div>

    <!-- Latest Payments -->
    <div class="admin-panel animate-fade-in-up animate-delay-400">
        <div class="admin-panel-header">Derniers Paiements</div>
        <div class="admin-panel-content">
            @forelse($latestPayments ?? [] as $payment)
                <div class="flex items-center justify-between py-3 border-b border-gray-700 last:border-b-0">
                    <div>
                        <div class="font-medium text-white">{{ $payment->user->name ?? 'N/A' }}</div>
                        <div class="text-sm text-gray-400">{{ number_format($payment->abonnement->price ?? 0, 0, '.', ' ') }} DH</div>
                    </div>
                    <div class="admin-badge admin-badge-success">
                        {{ $payment->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-400">Aucun paiement trouvé</div>
            @endforelse
            <a href="{{ route('admin.payments.index') }}" class="gym-btn-secondary gym-btn-sm mt-4">
                Voir tous les paiements
            </a>
        </div>
    </div>

    <!-- Latest Abonnements -->
    <div class="admin-panel animate-fade-in-up animate-delay-500">
        <div class="admin-panel-header">Derniers Abonnements Ajoutés</div>
        <div class="admin-panel-content">
            @forelse($latestAbonnements as $abonnement)
                <div class="flex items-center justify-between py-3 border-b border-gray-700 last:border-b-0">
                    <div>
                        <div class="font-medium text-white">{{ $abonnement->name }}</div>
                        <div class="text-sm text-gray-400">{{ $abonnement->created_at->format('d/m/Y') }}</div>
                    </div>
                    <div class="admin-badge admin-badge-warning">
                        {{ $abonnement->created_at->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-400">Aucun abonnement trouvé</div>
            @endforelse
            <a href="{{ route('admin.abonnements.index') }}" class="gym-btn-secondary gym-btn-sm mt-4">
                Voir tous les abonnements
            </a>
        </div>
    </div>
</div>
@endsection
