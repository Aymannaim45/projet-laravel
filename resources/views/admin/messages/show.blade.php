@extends('layouts.admin')

@section('title', 'Détails du Message')

@section('content')
<!-- Message Details -->
<div class="admin-panel animate-fade-in-up">
    <div class="admin-panel-header">
        <div class="flex justify-between items-center">
            <span>Détails du Message</span>
            <a href="{{ route('admin.messages.index') }}" class="gym-btn-secondary gym-btn-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour aux messages
            </a>
        </div>
    </div>
    
    <div class="admin-panel-content">
        <!-- Message Header Card -->
        <div class="bg-gym-dark border border-gray-700 rounded-lg p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <!-- Sender Info -->
                <div class="flex items-start gap-6">
                    <div>
                        <h3 class="text-xl font-semibold text-white mb-1">{{ $message->name }}</h3>
                        <p class="text-gray-300 text-sm">{{ $message->email }}</p>
                        <p class="text-gray-500 text-xs">{{ $message->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                
                <!-- Status Badge & Actions -->
                <div class="flex items-center gap-3">
                    @if($message->is_read ?? false)
                        <span class="admin-badge admin-badge-success">Lu</span>
                    @else
                        <span class="admin-badge admin-badge-warning">Non lu</span>
                    @endif
                    
                    <form method="POST" action="{{ route('admin.messages.destroy', $message->id) }}" 
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message?')" 
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-400 transition-colors p-2 hover:bg-gray-700/50 rounded-lg"
                                title="Supprimer le message">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Subject Card -->
        <div class="bg-gym-dark border border-gray-700 rounded-lg p-6 mb-6">
            <h4 class="text-lg font-semibold text-gym-orange mb-3 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 12h10m-7 5h10" />
                </svg>
                Sujet
            </h4>
            <p class="text-white text-lg leading-relaxed">{{ $message->subject }}</p>
        </div>

        <!-- Message Content Card -->
        <div class="bg-gym-dark border border-gray-700 rounded-lg p-6 mb-6">
            <h4 class="text-lg font-semibold text-gym-orange mb-3 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
                Message
            </h4>
            <div class="text-gray-100 text-base leading-relaxed whitespace-pre-wrap bg-gray-800/50 rounded-lg p-4 border border-gray-600/50">
                {{ $message->message }}
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
            @if(!($message->is_read ?? false))
                <form method="POST" action="{{ route('admin.messages.mark-read', $message->id) }}" class="inline">
                    @csrf
                    <button type="submit" class="gym-btn-secondary flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Marquer comme lu
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
