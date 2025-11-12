@extends('layouts.admin')

@section('title', 'Archief - Admin - Gemeente Klachtensysteem')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-yellow-500/40">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-4xl font-black text-white">Archief</h1>
                    <p class="text-gray-400 font-medium">Gearchiveerde klachten beheren</p>
                </div>
            </div>
        </div>

        @if($klachten->isEmpty())
            <!-- Empty State -->
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-12 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-yellow-500/20 to-orange-600/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">Geen gearchiveerde klachten</h3>
                <p class="text-gray-400 mb-6">Er zijn momenteel geen klachten in het archief.</p>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Terug naar Dashboard
                </a>
            </div>
        @else
            <!-- Archived Complaints Table -->
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-slate-700/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-white">Gearchiveerde Klachten</h2>
                            <p class="text-sm text-gray-400 mt-1">{{ $klachten->total() }} {{ $klachten->total() === 1 ? 'klacht' : 'klachten' }} in archief</p>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-800/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Klacht</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Categorie</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Gearchiveerd</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Acties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            @foreach($klachten as $klacht)
                                <tr class="hover:bg-slate-800/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center justify-center w-10 h-10 bg-gradient-to-br from-yellow-500 to-orange-600 text-white font-bold rounded-lg">
                                            {{ $klacht->id }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <p class="text-sm font-bold text-white truncate">{{ $klacht->naam }}</p>
                                            <p class="text-sm text-gray-300 truncate">{{ Str::limit($klacht->beschrijving, 50) }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center rounded-xl px-3 py-1.5 text-xs font-bold
                                            @if($klacht->status === 'open') bg-red-500/20 text-red-400 border border-red-500/30
                                            @elseif($klacht->status === 'in_behandeling') bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                                            @else bg-green-500/20 text-green-400 border border-green-500/30
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $klacht->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-300">{{ ucfirst($klacht->categorie) }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-400">{{ $klacht->archived_at->format('d-m-Y H:i') }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.klacht.show', $klacht->id) }}" 
                                               class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Bekijk
                                            </a>
                                            <form action="{{ route('admin.klacht.unarchive', $klacht->id) }}" method="POST" class="inline" id="unarchive-form-{{ $klacht->id }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="button" 
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-lg transition-colors"
                                                        onclick="handleUnarchive({{ $klacht->id }})">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                    </svg>
                                                    Herstel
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
                @if($klachten->hasPages())
                    <div class="p-6 border-t border-slate-700/50">
                        {{ $klachten->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script data-version="3.0-{{ time() }}">
// Inline modern dialog implementation - v3.0 with high contrast buttons
function createModernDialog(options) {
    return new Promise((resolve) => {
        const dialog = document.createElement('div');
        dialog.className = 'fixed inset-0 z-[9999] flex items-center justify-center p-4 animate-in fade-in duration-200';
        dialog.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
        dialog.style.backdropFilter = 'blur(8px)';
        
        const content = document.createElement('div');
        content.className = 'bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl shadow-2xl max-w-md w-full p-8 animate-in zoom-in-95 duration-200 border-2 border-slate-700';
        
        content.innerHTML = `
            <div class="flex flex-col items-center text-center">
                ${options.icon || ''}
                <h3 class="text-2xl font-black text-white mb-3 mt-4">${options.title}</h3>
                <p class="text-gray-300 mb-8 text-base leading-relaxed font-medium">${options.description}</p>
                <div class="flex gap-3 w-full">
                    <button 
                        id="dialog-cancel" 
                        class="flex-1 px-6 py-3.5 bg-slate-700 hover:bg-slate-600 text-white font-bold rounded-xl transition-all border-2 border-slate-600 hover:border-slate-500 shadow-lg hover:shadow-xl hover:scale-105"
                    >
                        ${options.cancelText || 'Annuleren'}
                    </button>
                    <button 
                        id="dialog-confirm" 
                        class="flex-1 px-6 py-3.5 ${options.variant === 'danger' 
                            ? 'bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 border-red-500' 
                            : 'bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 border-green-500'
                        } text-white font-bold rounded-xl transition-all border-2 shadow-lg hover:shadow-xl hover:scale-105"
                    >
                        ${options.confirmText || 'Bevestigen'}
                    </button>
                </div>
            </div>
        `;
        
        dialog.appendChild(content);
        document.body.appendChild(dialog);
        
        const handleResponse = (confirmed) => {
            dialog.classList.add('animate-out', 'fade-out', 'duration-200');
            setTimeout(() => {
                document.body.removeChild(dialog);
                resolve(confirmed);
            }, 200);
        };
        
        content.querySelector('#dialog-confirm').addEventListener('click', () => handleResponse(true));
        content.querySelector('#dialog-cancel').addEventListener('click', () => handleResponse(false));
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) handleResponse(false);
        });
    });
}

window.dialogConfirm = createModernDialog;

// Handle unarchive with modern dialog
async function handleUnarchive(klachtId) {
    const confirmed = await window.dialogConfirm({
        title: 'Klacht Herstellen',
        description: 'Weet je zeker dat je deze klacht wilt herstellen uit het archief? De klacht wordt weer zichtbaar op het dashboard.',
        confirmText: 'Ja, Herstellen',
        cancelText: 'Annuleren',
        variant: 'default',
        icon: `
            <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
        `
    });
    
    if (confirmed) {
        document.getElementById('unarchive-form-' + klachtId).submit();
    }
}
</script>
@endpush
