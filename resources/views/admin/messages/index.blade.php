@extends('layouts.admin')

@section('content')
<!-- Search and Actions -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 animate-fade-in-up">
    <div class="flex-1 max-w-md">
        <input type="text" 
               placeholder="Rechercher un message..." 
               class="admin-search w-full">
    </div>
    <div class="flex gap-3">
        <form method="POST" action="{{ route('admin.messages.markAllRead') }}" class="inline">
            @csrf
            <button type="submit" class="gym-btn-primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                Marquer comme lu
            </button>
        </form>
    </div>
</div>

<!-- Messages Table -->
<div class="admin-panel animate-fade-in-up animate-delay-200">
    <div class="admin-panel-header">
        <div class="flex justify-between items-center">
            <span>Messages de Contact</span>
            <span class="text-sm text-gray-400">Total: {{ $messages->count() ?? 0 }} messages</span>
        </div>
    </div>
    <div class="admin-panel-content">
        @if(isset($messages) && $messages->count() > 0)
            <div class="table-container">
                <div class="overflow-x-auto">
                    <table class="admin-table w-full">
                    <thead>
                        <tr>
                            <th class="min-w-[180px] px-4">Nom</th>
                            <th class="min-w-[220px] px-4">Email</th>
                            <th class="min-w-[200px] px-4">Sujet</th>
                            <th class="w-36 text-center px-4">Date</th>
                            <th class="w-28 text-center px-4">Statut</th>
                            <th class="w-40 text-center px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                        <tr class="hover:bg-gray-800/50 transition-colors border-b border-gray-700/30">
                            <td class="py-3">
                                <div class="px-4">
                                    <div class="font-medium text-gray-100 truncate" title="{{ $message->name }}">
                                        {{ $message->name }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="px-4">
                                    <a href="mailto:{{ $message->email }}" 
                                       class="text-sm text-gray-300 hover:text-gym-orange transition-colors truncate block hover:underline"
                                       title="{{ $message->email }}">
                                        {{ $message->email }}
                                    </a>
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="px-4">
                                    <div class="text-sm font-medium text-gray-200 truncate" title="{{ $message->subject }}">
                                        {{ $message->subject }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 text-center">
                                <div class="px-4">
                                    <span class="text-sm text-gray-300 whitespace-nowrap">
                                        {{ $message->created_at->format('d/m/Y') }}
                                        <br class="hidden sm:block">
                                        <span class="text-xs text-gray-400">{{ $message->created_at->format('H:i') }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="py-3 text-center">
                                <div class="px-4 flex justify-center">
                                    @if($message->is_read ?? false)
                                        <span class="admin-badge admin-badge-success text-xs px-3 py-1">Lu</span>
                                    @else
                                        <span class="admin-badge admin-badge-warning text-xs px-3 py-1">Non lu</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="px-4">
                                    <div class="admin-actions flex justify-center items-center gap-3">
                                        <a href="{{ route('admin.messages.show', $message->id) }}" 
                                           class="text-gym-orange hover:text-gym-orange-dark transition-colors p-2 hover:bg-gray-700/50 rounded-lg"
                                           title="Voir le message">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.messages.destroy', $message->id) }}" 
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message?')" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-gray-400 hover:text-red-500 transition-colors p-2 hover:bg-gray-700/50 rounded-lg"
                                                    title="Supprimer le message">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
            
            <!-- Pagination -->
            @if(isset($messages) && method_exists($messages, 'links'))
                <div class="flex justify-between items-center mt-6">
                    <div class="text-sm text-gray-400">
                        Affichage de {{ $messages->firstItem() ?? 0 }} à {{ $messages->lastItem() ?? 0 }} sur {{ $messages->total() }} résultats
                    </div>
                    <div class="flex gap-2">
                        {{ $messages->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-400 mb-2">Aucun message trouvé</h3>
                <p class="text-gray-500 mb-6">Aucun message de contact n'a été reçu pour le moment</p>
            </div>
        @endif
    </div>
</div>
@endsection
