@extends('layouts.admin')

@section('title', 'Beheer - Admin - Gemeente Klachtensysteem')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-purple-500/40">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-4xl font-black text-white">Data & Gebruikersbeheer</h1>
                    <p class="text-gray-400 font-medium">Beheer gebruikers, data en privacy compliance</p>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="mb-8">
            <div class="border-b border-slate-700">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <button onclick="switchTab('users')" id="tab-users" class="tab-button active border-b-2 border-blue-500 py-4 px-1 text-sm font-bold text-blue-400">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        Gebruikers
                    </button>
                    <button onclick="switchTab('gdpr')" id="tab-gdpr" class="tab-button border-b-2 border-transparent py-4 px-1 text-sm font-bold text-gray-400 hover:text-gray-300 hover:border-gray-300">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        AVG/GDPR Tools
                    </button>
                    <button onclick="switchTab('stats')" id="tab-stats" class="tab-button border-b-2 border-transparent py-4 px-1 text-sm font-bold text-gray-400 hover:text-gray-300 hover:border-gray-300">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Statistieken
                    </button>
                </nav>
            </div>
        </div>

        <!-- Users Tab -->
        <div id="content-users" class="tab-content">
            @php
                $users = \App\Models\User::where('role', '!=', 'admin')
                    ->orWhereNull('role')
                    ->withCount('klachten')
                    ->orderBy('created_at', 'desc')
                    ->paginate(15);
            @endphp

            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-slate-700/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-white">Geregistreerde Gebruikers</h2>
                            <p class="text-sm text-gray-400 mt-1">{{ $users->total() }} {{ $users->total() === 1 ? 'gebruiker' : 'gebruikers' }} in systeem</p>
                        </div>
                    </div>
                </div>

                @if($users->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-24 h-24 bg-gradient-to-br from-gray-500/20 to-gray-600/20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Geen gebruikers</h3>
                        <p class="text-gray-400">Er zijn nog geen geregistreerde gebruikers in het systeem.</p>
                    </div>
                @else
                    <div class="overflow-x-auto mobile-table-wrapper">
                        <table class="w-full min-w-[640px]">
                            <thead class="bg-slate-800/50">
                                <tr>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Gebruiker</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider hide-mobile">Email</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider hide-mobile">Rol</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Klachten</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider hide-mobile">Geregistreerd</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Acties</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/50">
                                @foreach($users as $user)
                                    <tr class="hover:bg-slate-800/30 transition-colors">
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <div class="flex items-center gap-2 md:gap-3">
                                                <div class="w-8 h-8 md:w-10 md:h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xs md:text-sm font-bold flex-shrink-0">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <div class="min-w-0">
                                                    <span class="text-sm font-bold text-white block truncate">{{ $user->name }}</span>
                                                    <span class="text-xs text-gray-400 block truncate md:hidden">{{ $user->email }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4 hide-mobile">
                                            <span class="text-sm text-gray-300">{{ $user->email }}</span>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4 hide-mobile">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                                @if($user->role === 'admin') bg-purple-500/20 text-purple-400 border border-purple-500/30
                                                @else bg-blue-500/20 text-blue-400 border border-blue-500/30
                                                @endif">
                                                {{ ucfirst($user->role ?? 'user') }}
                                            </span>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <span class="text-sm text-gray-300">{{ $user->klachten_count }}</span>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4 hide-mobile">
                                            <span class="text-sm text-gray-400">{{ $user->created_at->format('d-m-Y') }}</span>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <button onclick="viewUserData('{{ $user->email }}')" class="text-blue-400 hover:text-blue-300 text-xs md:text-sm font-medium whitespace-nowrap">
                                                <span class="hidden md:inline">Bekijk data</span>
                                                <svg class="w-5 h-5 md:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($users->hasPages())
                        <div class="p-6 border-t border-slate-700/50">
                            {{ $users->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <!-- GDPR Tab -->
        <div id="content-gdpr" class="tab-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Export Data -->
                <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-1">Gegevens Exporteren</h3>
                            <p class="text-sm text-gray-400">Download alle data van een gebruiker</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.personal-data.export') }}" method="GET" class="space-y-4">
                        <div>
                            <label for="export_email" class="block text-sm font-medium text-gray-300 mb-2">E-mailadres</label>
                            <input 
                                type="email" 
                                id="export_email" 
                                name="email" 
                                required
                                placeholder="gebruiker@example.com"
                                class="w-full px-4 py-3 bg-slate-900/80 border-2 border-slate-700/50 focus:border-blue-500 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                            />
                        </div>
                        <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-lg transition-all inline-flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                            </svg>
                            Exporteren
                        </button>
                    </form>
                </div>

                <!-- Delete Data -->
                <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border-2 border-red-600/30 shadow-2xl rounded-2xl p-8">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white mb-1">Gegevens Verwijderen</h3>
                            <p class="text-sm text-red-300">Permanent verwijderen van gebruikersgegevens</p>
                        </div>
                    </div>
                    
                    <form id="delete-personal-data-form" class="space-y-4">
                        <div>
                            <label for="delete_email" class="block text-sm font-medium text-gray-300 mb-2">E-mailadres</label>
                            <input 
                                type="email" 
                                id="delete_email" 
                                name="email" 
                                required
                                placeholder="gebruiker@example.com"
                                class="w-full px-4 py-3 bg-slate-900/80 border-2 border-red-600/50 focus:border-red-500 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500/30"
                            />
                        </div>
                        <div class="flex items-start gap-2 p-3 bg-red-900/20 rounded-lg border border-red-700/50">
                            <input type="checkbox" id="confirm_deletion" required class="mt-1 h-4 w-4 text-red-600 focus:ring-red-500 border-red-600 rounded">
                            <label for="confirm_deletion" class="text-xs text-red-200 font-medium">
                                Ik bevestig dat ik alle gegevens permanent wil verwijderen. Deze actie kan niet ongedaan worden gemaakt.
                            </label>
                        </div>
                        <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold rounded-lg transition-all inline-flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Permanent Verwijderen
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 border border-slate-700/50 rounded-xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-amber-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-white">Bewaartermijnen</h3>
                    </div>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li>• Klachten: 6 maanden</li>
                        <li>• IP-adressen: 30 dagen</li>
                        <li>• Foto's: Zolang klacht actief</li>
                    </ul>
                </div>

                <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 border border-slate-700/50 rounded-xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-white">Rechten Burgers</h3>
                    </div>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li>• Recht op inzage</li>
                        <li>• Recht op rectificatie</li>
                        <li>• Recht op verwijdering</li>
                    </ul>
                </div>

                <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 border border-slate-700/50 rounded-xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-white">Beveiliging</h3>
                    </div>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li>• Versleutelde opslag</li>
                        <li>• Toegangscontrole</li>
                        <li>• Audit logging</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Statistics Tab -->
        <div id="content-stats" class="tab-content hidden">
            @php
                $totalUsers = \App\Models\User::where('role', '!=', 'admin')->orWhereNull('role')->count();
                $totalKlachten = \App\Models\Klacht::count();
                $archivedKlachten = \App\Models\Klacht::whereNotNull('archived_at')->count();
                $usersWithKlachten = \App\Models\User::where(function($q) {
                    $q->where('role', '!=', 'admin')->orWhereNull('role');
                })->has('klachten')->count();
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-500/20 to-blue-600/20 border border-blue-500/30 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500/30 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-white mb-1">{{ $totalUsers }}</div>
                    <div class="text-sm text-blue-300 font-medium">Totaal Gebruikers</div>
                </div>

                <div class="bg-gradient-to-br from-green-500/20 to-green-600/20 border border-green-500/30 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500/30 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-white mb-1">{{ $totalKlachten }}</div>
                    <div class="text-sm text-green-300 font-medium">Totaal Klachten</div>
                </div>

                <div class="bg-gradient-to-br from-yellow-500/20 to-yellow-600/20 border border-yellow-500/30 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-yellow-500/30 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-white mb-1">{{ $archivedKlachten }}</div>
                    <div class="text-sm text-yellow-300 font-medium">Gearchiveerd</div>
                </div>

                <div class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 border border-purple-500/30 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500/30 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-white mb-1">{{ $usersWithKlachten }}</div>
                    <div class="text-sm text-purple-300 font-medium">Actieve Gebruikers</div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                <h3 class="text-xl font-bold text-white mb-6">Recente Activiteit</h3>
                @php
                    $recentUsers = \App\Models\User::where('role', '!=', 'admin')
                        ->orWhereNull('role')
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
                @endphp
                <div class="space-y-4">
                    @foreach($recentUsers as $user)
                        <div class="flex items-center justify-between p-4 bg-slate-800/50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-white">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $user->email }}</div>
                                </div>
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $user->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script data-version="3.0-{{ time() }}">
// Modern dialog implementation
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
                            : 'bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 border-blue-500'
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

// Tab switching
function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active', 'border-blue-500', 'text-blue-400');
        button.classList.add('border-transparent', 'text-gray-400');
    });
    
    document.getElementById('content-' + tabName).classList.remove('hidden');
    
    const activeTab = document.getElementById('tab-' + tabName);
    activeTab.classList.add('active', 'border-blue-500', 'text-blue-400');
    activeTab.classList.remove('border-transparent', 'text-gray-400');
}

// View user data
function viewUserData(email) {
    window.location.href = '{{ route('admin.personal-data.export') }}?email=' + encodeURIComponent(email);
}

// Handle delete form with modern dialog
document.addEventListener('DOMContentLoaded', function() {
    const deleteForm = document.getElementById('delete-personal-data-form');
    if (deleteForm) {
        deleteForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('delete_email').value;
            const confirmed = document.getElementById('confirm_deletion').checked;
            
            if (!email || !confirmed) {
                await window.dialogConfirm({
                    title: 'Velden Ontbreken',
                    description: 'Vul alle velden in en bevestig de verwijdering.',
                    confirmText: 'OK',
                    cancelText: '',
                    variant: 'default',
                    icon: `
                        <svg class="w-16 h-16 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    `
                });
                return;
            }
            
            const finalConfirm = await window.dialogConfirm({
                title: 'Permanent Verwijderen',
                description: `U staat op het punt om ALLE persoonlijke gegevens voor "${email}" permanent te verwijderen. Dit kan NIET ongedaan worden gemaakt! Weet u zeker dat u wilt doorgaan?`,
                confirmText: 'Ja, Verwijderen',
                cancelText: 'Annuleren',
                variant: 'danger',
                icon: `
                    <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                `
            });
            
            if (finalConfirm) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('admin.personal-data.delete') }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);
                
                const emailField = document.createElement('input');
                emailField.type = 'hidden';
                emailField.name = 'email';
                emailField.value = email;
                form.appendChild(emailField);
                
                const confirmField = document.createElement('input');
                confirmField.type = 'hidden';
                confirmField.name = 'confirm_deletion';
                confirmField.value = '1';
                form.appendChild(confirmField);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
});
</script>
@endpush
