@extends('layouts.admin')

@section('header', 'Détails du Membre')

@section('content')
<!-- Member Details -->
<div class="admin-panel animate-fade-in-up">
    <div class="admin-panel-header">
        <div class="flex justify-between items-center">
            <span>Détails du Membre: {{ $member->name }}</span>
            <div class="flex gap-3">
                <a href="{{ route('admin.members.edit', $member->id) }}" class="gym-btn-primary gym-btn-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Modifier
                </a>
                <a href="{{ route('admin.members.index') }}" class="gym-btn-secondary gym-btn-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Retour
                </a>
            </div>
        </div>
    </div>
    <div class="admin-panel-content">
        <div class="space-y-6">
            <!-- Member Info -->
            <div class="flex items-start gap-6">
                <div class="flex-1">
                    <h3 class="text-2xl font-bold text-white mb-2">{{ $member->name }}</h3>
                    <p class="text-gray-400 mb-4">{{ $member->email }}</p>
                    <div class="flex gap-4">
                        <span class="admin-badge admin-badge-success">Actif</span>
                        <span class="text-sm text-gray-400">Inscrit le: {{ $member->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-lg font-semibold text-gym-orange mb-3">Contact</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Téléphone:</span>
                            <span class="text-white">{{ $member->telephone ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Email:</span>
                            <span class="text-white">{{ $member->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">CIN:</span>
                            <span class="text-white">{{ $member->cin ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold text-gym-orange mb-3">Personnel</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Adresse:</span>
                            <span class="text-white">{{ $member->address ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Date de Naissance:</span>
                            <span class="text-white">
                                @if($member->date_of_birth)
                                    {{ $member->date_of_birth instanceof \Carbon\Carbon ? $member->date_of_birth->format('d/m/Y') : \Carbon\Carbon::parse($member->date_of_birth)->format('d/m/Y') }}
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
