@extends('layouts.admin')

@section('content')
<!-- Search and Actions -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 animate-fade-in-up">
    <div class="flex-1 max-w-md">
        <form method="GET" action="{{ route('admin.members.index') }}">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') ?? '' }}" 
                   placeholder="Rechercher un membre..." 
                   class="admin-search w-full">
        </form>
    </div>
    <div>
        <a href="{{ route('admin.members.create') }}" class="gym-btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Ajouter un membre
        </a>
    </div>
</div>

<!-- Members Table -->
<div class="admin-panel animate-fade-in-up animate-delay-200">
    <div class="admin-panel-header">
        <div class="flex justify-between items-center">
            <span>Liste des Membres</span>
            <span class="text-sm text-gray-400">Total: {{ $members->count() ?? 0 }} membres</span>
        </div>
    </div>
    <div class="admin-panel-content">
        @if(isset($members) && $members->count() > 0)
            <div class="overflow-hidden">
                <table class="admin-table w-full" style="table-layout: fixed; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider" style="background: #2b2b2b; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.08);">Nom</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider" style="background: #2b2b2b; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.08);">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider" style="background: #2b2b2b; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.08);">Téléphone</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider" style="background: #2b2b2b; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.08);">Date d'inscription</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider" style="background: #2b2b2b; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.08);">Statut</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider" style="background: #2b2b2b; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.08);">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $member)
                        <tr class="hover:bg-gray-700" style="background: #1f1f1f; color: #ddd;">
                            <td class="px-4 py-4" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                                <span class="font-medium truncate">{{ $member->name }}</span>
                            </td>
                            <td class="px-4 py-4 text-sm" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                                <div class="truncate" title="{{ $member->email }}">{{ $member->email }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm" style="border-bottom: 1px solid rgba(255,255,255,0.08);">{{ $member->telephone ?? '-' }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm" style="border-bottom: 1px solid rgba(255,255,255,0.08);">{{ $member->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                                @if($member->status === 'active')
                                    <span class="admin-badge admin-badge-success">Actif</span>
                                @elseif($member->status === 'inactive')
                                    <span class="admin-badge admin-badge-danger">Inactif</span>
                                @else
                                    <span class="admin-badge admin-badge-secondary">{{ $member->status }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                                <div class="admin-actions flex items-center space-x-2">
                                    <a href="{{ route('admin.members.show', $member->id) }}" class="text-gym-orange hover:text-gym-orange-dark flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.members.edit', $member->id) }}" class="text-gray-400 hover:text-gym-orange flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.members.destroy', $member->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce membre?')" class="flex-shrink-0">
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
            @if(isset($members) && method_exists($members, 'links'))
                <div class="flex justify-between items-center mt-6">
                    <div class="text-sm text-gray-400">
                        Affichage de {{ $members->firstItem() ?? 0 }} à {{ $members->lastItem() ?? 0 }} sur {{ $members->total() }} résultats
                    </div>
                    <div class="flex gap-2">
                        {{ $members->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-400 mb-2">Aucun membre trouvé</h3>
                <p class="text-gray-500 mb-6">Commencez par ajouter votre premier membre</p>
                <a href="{{ route('admin.members.create') }}" class="gym-btn-primary">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajouter un membre
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
