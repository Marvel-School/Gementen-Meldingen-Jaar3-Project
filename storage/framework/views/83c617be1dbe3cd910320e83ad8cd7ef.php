<?php $__env->startSection('title', 'Dashboard - Admin - Gemeente Klachtensysteem'); ?>
<?php $__env->startSection('meta-description', 'Beheerders dashboard voor het Gemeente Klachtensysteem'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Modern animated background with particles */
    .dashboard-bg {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        min-height: 100vh;
        overflow: hidden;
    }
    
    .dashboard-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 40% 20%, rgba(236, 72, 153, 0.08) 0%, transparent 50%);
        animation: backgroundShift 20s ease-in-out infinite;
        pointer-events: none;
    }
    
    @keyframes backgroundShift {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-20px, 20px) scale(1.05); }
    }
    
    /* Shine border effect for stat cards */
    .stat-card {
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(148, 163, 184, 0.1);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit;
        padding: 2px;
        background: linear-gradient(135deg, transparent, rgba(59, 130, 246, 0.5), transparent);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        opacity: 0;
        transition: opacity 0.4s;
    }
    
    .stat-card:hover::before {
        opacity: 1;
        animation: shine-rotate 2s linear infinite;
    }
    
    @keyframes shine-rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 
            0 20px 40px rgba(0, 0, 0, 0.4),
            0 0 0 1px rgba(59, 130, 246, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        border-color: rgba(59, 130, 246, 0.3);
    }
    
    /* Animated icon with glow */
    .stat-icon {
        position: relative;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    
    .stat-card:hover .stat-icon {
        transform: scale(1.15) rotate(-5deg);
        filter: drop-shadow(0 0 20px currentColor);
    }
    
    /* Number ticker with gradient */
    .stat-number {
        font-variant-numeric: tabular-nums;
        transition: all 0.4s ease;
        background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #ec4899 100%);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: gradientFlow 3s ease infinite;
    }
    
    @keyframes gradientFlow {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    .stat-card:hover .stat-number {
        transform: scale(1.08);
        animation-duration: 1.5s;
    }
    
    /* Magic card effect for modern cards */
    .modern-card {
        position: relative;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.98) 100%);
        border: 1px solid rgba(148, 163, 184, 0.15);
        box-shadow: 
            0 10px 40px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        transition: all 0.3s ease;
    }
    
    .modern-card:hover {
        box-shadow: 
            0 20px 60px rgba(0, 0, 0, 0.4),
            0 0 0 1px rgba(59, 130, 246, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
    }
    
    /* Smooth table row with spotlight effect */
    .table-row-hover {
        position: relative;
        transition: all 0.2s ease;
    }
    
    .table-row-hover::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(180deg, #3b82f6, #8b5cf6);
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    
    .table-row-hover:hover {
        background: linear-gradient(90deg, rgba(59, 130, 246, 0.05) 0%, transparent 100%);
    }
    
    .table-row-hover:hover::before {
        opacity: 1;
    }
    
    /* Pulse animation for live indicator */
    @keyframes pulse-glow {
        0%, 100% {
            opacity: 1;
            box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7);
        }
        50% {
            opacity: 0.8;
            box-shadow: 0 0 0 8px rgba(59, 130, 246, 0);
        }
    }
    
    .animate-pulse-glow {
        animation: pulse-glow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    /* Status badges with glow */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.875rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    
    .status-badge:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
    
    /* Animated gradient border for inputs */
    .input-glow {
        position: relative;
    }
    
    .input-glow::before {
        content: '';
        position: absolute;
        inset: -2px;
        border-radius: inherit;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6, #ec4899);
        background-size: 200% 200%;
        opacity: 0;
        transition: opacity 0.3s;
        z-index: -1;
        animation: gradientFlow 3s ease infinite;
    }
    
    .input-glow:focus-within::before {
        opacity: 0.5;
    }
    
    /* Shimmer effect for buttons */
    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }
    
    .btn-shimmer {
        background: linear-gradient(90deg, 
            rgba(59, 130, 246, 1) 0%, 
            rgba(96, 165, 250, 1) 25%,
            rgba(147, 197, 253, 1) 50%,
            rgba(96, 165, 250, 1) 75%,
            rgba(59, 130, 246, 1) 100%
        );
        background-size: 200% auto;
        transition: all 0.3s ease;
    }
    
    .btn-shimmer:hover {
        animation: shimmer 2s linear infinite;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
    }
    
    /* Mobile responsive */
    @media (max-width: 768px) {
        .mobile-table {
            display: block;
        }
        .mobile-table thead {
            display: none;
        }
        .mobile-table tbody,
        .mobile-table tr,
        .mobile-table td {
            display: block;
        }
        .mobile-table tr {
            border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            backdrop-filter: blur(10px);
        }
        .mobile-table td {
            border: none;
            padding: 0.5rem 0;
        }
        .mobile-table td:before {
            content: attr(data-label) ": ";
            font-weight: 600;
            color: rgba(148, 163, 184, 0.8);
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-bg p-6" data-admin-dashboard>
    <!-- Modern Page Header with Gradient -->
    <div class="mb-12 relative">
        <div class="flex items-center justify-between">
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-blue-500/20 via-purple-500/20 to-pink-500/20 rounded-2xl blur-2xl opacity-50"></div>
                <div class="relative">
                    <h1 class="text-6xl font-black text-white mb-3 tracking-tight flex items-center">
                        Dashboard
                        <span class="inline-block w-3 h-3 bg-blue-500 rounded-full ml-3 animate-pulse-glow"></span>
                    </h1>
                    <p class="text-xl text-gray-300 font-medium flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Realtime overzicht van alle klachten en statistieken
                    </p>
                </div>
            </div>
            <div class="hidden lg:flex items-center space-x-4">
                <div class="px-5 py-3 bg-gradient-to-br from-slate-800/80 to-slate-900/80 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-xl hover:shadow-2xl transition-all hover:scale-105">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Laatste update</p>
                            <p class="text-lg font-black text-white"><?php echo e(now()->format('H:i')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards with Modern Design -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Total Complaints -->
        <div class="stat-card rounded-2xl group cursor-pointer">
            <div class="flex flex-col p-7">
                <div class="flex items-start justify-between mb-6">
                    <div class="stat-icon w-16 h-16 bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-2xl shadow-blue-500/40 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                        <svg class="w-8 h-8 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">
                            TOTAAL
                        </span>
                    </div>
                </div>
                <div>
                    <p class="text-5xl font-black stat-number mb-2"><?php echo e($statistics['total'] ?? 0); ?></p>
                    <p class="text-sm text-gray-400 font-semibold uppercase tracking-wide">Alle klachten</p>
                </div>
            </div>
        </div>

        <!-- New Complaints -->
        <div class="stat-card rounded-2xl group cursor-pointer">
            <div class="flex flex-col p-7">
                <div class="flex items-start justify-between mb-6">
                    <div class="stat-icon w-16 h-16 bg-gradient-to-br from-red-500 via-pink-600 to-rose-700 rounded-2xl flex items-center justify-center shadow-2xl shadow-red-500/40 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                        <svg class="w-8 h-8 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-500/20 text-red-400 border border-red-500/30">
                            NIEUW
                        </span>
                    </div>
                </div>
                <div>
                    <p class="text-5xl font-black stat-number mb-2"><?php echo e($statistics['nieuw'] ?? 0); ?></p>
                    <p class="text-sm text-gray-400 font-semibold uppercase tracking-wide">Nieuwe meldingen</p>
                </div>
            </div>
        </div>

        <!-- In Progress -->
        <div class="stat-card rounded-2xl group cursor-pointer">
            <div class="flex flex-col p-7">
                <div class="flex items-start justify-between mb-6">
                    <div class="stat-icon w-16 h-16 bg-gradient-to-br from-amber-500 via-orange-600 to-yellow-700 rounded-2xl flex items-center justify-center shadow-2xl shadow-amber-500/40 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                        <svg class="w-8 h-8 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">
                            ACTIEF
                        </span>
                    </div>
                </div>
                <div>
                    <p class="text-5xl font-black stat-number mb-2"><?php echo e($statistics['in_behandeling'] ?? 0); ?></p>
                    <p class="text-sm text-gray-400 font-semibold uppercase tracking-wide">In behandeling</p>
                </div>
            </div>
        </div>

        <!-- Resolved -->
        <div class="stat-card rounded-2xl group cursor-pointer">
            <div class="flex flex-col p-7">
                <div class="flex items-start justify-between mb-6">
                    <div class="stat-icon w-16 h-16 bg-gradient-to-br from-emerald-500 via-green-600 to-teal-700 rounded-2xl flex items-center justify-center shadow-2xl shadow-emerald-500/40 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                        <svg class="w-8 h-8 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                            KLAAR
                        </span>
                    </div>
                </div>
                <div>
                    <p class="text-5xl font-black stat-number mb-2"><?php echo e($statistics['opgelost'] ?? 0); ?></p>
                    <p class="text-sm text-gray-400 font-semibold uppercase tracking-wide">Opgelost</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Search and Filter Section -->
    <div class="modern-card rounded-2xl p-8 mb-8">
        <div class="flex items-center space-x-4 mb-8">
            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 via-pink-600 to-rose-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-purple-500/40 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                <svg class="w-7 h-7 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-black text-white flex items-center gap-2">
                    Zoeken & Filteren
                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-bold bg-purple-500/20 text-purple-400 border border-purple-500/30">
                        SNEL
                    </span>
                </h2>
                <p class="text-sm text-gray-400 font-medium">Vind snel wat je zoekt met geavanceerde filters</p>
            </div>
        </div>
        
        <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>#results" class="space-y-6" id="filter-form">
            <div class="flex flex-col lg:flex-row lg:items-end lg:space-x-5 space-y-5 lg:space-y-0">
                <!-- Search with modern styling -->
                <div class="flex-1">
                    <label for="search" class="block text-sm font-bold text-gray-300 mb-3 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Zoeken
                    </label>
                    <div class="relative group input-glow">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="search" 
                            name="search" 
                            value="<?php echo e(request('search')); ?>"
                            class="w-full pl-14 pr-5 h-14 bg-slate-900/80 border-2 border-slate-700/50 focus:border-blue-500 rounded-xl transition-all text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 backdrop-blur-sm"
                            placeholder="Zoek op beschrijving, naam, email of adres..."
                        />
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="lg:w-64">
                    <label for="status" class="block text-sm font-bold text-gray-300 mb-3 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Status
                    </label>
                    <select 
                        id="status" 
                        name="status" 
                        class="w-full h-14 px-5 bg-slate-900/80 border-2 border-slate-700/50 focus:border-purple-500 rounded-xl transition-all text-white focus:outline-none focus:ring-2 focus:ring-purple-500/30 backdrop-blur-sm font-medium"
                    >
                        <option value="">Alle statussen</option>
                        <option value="nieuw" <?php echo e(request('status') == 'nieuw' ? 'selected' : ''); ?>>🔴 Nieuw</option>
                        <option value="in_behandeling" <?php echo e(request('status') == 'in_behandeling' ? 'selected' : ''); ?>>🟡 In behandeling</option>
                        <option value="opgelost" <?php echo e(request('status') == 'opgelost' ? 'selected' : ''); ?>>🟢 Opgelost</option>
                        <option value="gesloten" <?php echo e(request('status') == 'gesloten' ? 'selected' : ''); ?>>⚫ Gesloten</option>
                    </select>
                </div>

                <!-- Category Filter -->
                <div class="lg:w-64">
                    <label for="categorie" class="block text-sm font-bold text-gray-300 mb-3 uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        Categorie
                    </label>
                    <select 
                        id="categorie" 
                        name="categorie" 
                        class="w-full h-14 px-5 bg-slate-900/80 border-2 border-slate-700/50 focus:border-pink-500 rounded-xl transition-all text-white focus:outline-none focus:ring-2 focus:ring-pink-500/30 backdrop-blur-sm font-medium"
                    >
                        <option value="">Alle categorieën</option>
                        <option value="straatverlichting" <?php echo e(request('categorie') == 'straatverlichting' ? 'selected' : ''); ?>>💡 Straatverlichting</option>
                        <option value="zwerfvuil" <?php echo e(request('categorie') == 'zwerfvuil' ? 'selected' : ''); ?>>🗑️ Zwerfvuil</option>
                        <option value="groenvoorziening" <?php echo e(request('categorie') == 'groenvoorziening' ? 'selected' : ''); ?>>🌳 Groenvoorziening</option>
                        <option value="wegdek" <?php echo e(request('categorie') == 'wegdek' ? 'selected' : ''); ?>>🛣️ Wegdek</option>
                        <option value="overig" <?php echo e(request('categorie') == 'overig' ? 'selected' : ''); ?>>📋 Overig</option>
                    </select>
                </div>

                <!-- Filter Buttons with modern styling -->
                <div class="flex space-x-3">
                    <button type="submit" class="h-14 px-8 btn-shimmer text-white font-bold rounded-xl shadow-2xl shadow-blue-500/40 inline-flex items-center gap-2 hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Zoeken
                    </button>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="h-14 px-8 border-2 border-slate-600/50 bg-slate-800/50 hover:bg-slate-700/50 text-gray-200 font-bold rounded-xl transition-all inline-flex items-center gap-2 backdrop-blur-sm hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Recent Complaints Table - Modern Design -->
    <div id="results" class="modern-card rounded-2xl overflow-hidden scroll-mt-6">
        <!-- Modern Table Header -->
        <div class="p-8 bg-gradient-to-r from-slate-800/80 via-blue-900/20 to-slate-800/80 border-b border-slate-700/50 backdrop-blur-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 via-emerald-600 to-teal-700 rounded-2xl flex items-center justify-center shadow-2xl shadow-green-500/40 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                        <svg class="w-7 h-7 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-white flex items-center gap-3">
                            Recente Klachten
                            <?php if(isset($klachten) && $klachten->total() > 0): ?>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-500/20 text-green-400 border border-green-500/30">
                                    <?php echo e($klachten->total()); ?>

                                </span>
                            <?php endif; ?>
                        </h2>
                        <?php if(isset($klachten) && $klachten->total() > 0): ?>
                            <p class="text-sm text-gray-400 font-medium mt-1">
                                <?php echo e($klachten->total()); ?> <?php echo e($klachten->total() == 1 ? 'klacht' : 'klachten'); ?> gevonden
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="<?php echo e(route('admin.kaart')); ?>" class="inline-flex items-center gap-2 px-6 py-3 border-2 border-slate-600/50 rounded-xl bg-slate-800/50 text-gray-200 font-bold hover:bg-slate-700/50 hover:border-green-500/50 hover:shadow-xl hover:shadow-green-500/20 transition-all backdrop-blur-sm hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                        Kaartweergave
                    </a>
                </div>
            </div>
        </div>

        <?php if(isset($klachten) && $klachten->count() > 0): ?>
            <div class="overflow-x-auto">
                <?php if (isset($component)) { $__componentOriginal793d2b22631f88b8a3d00569a12acf88 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal793d2b22631f88b8a3d00569a12acf88 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.table','data' => ['id' => 'complaints-table','responsive' => 'true','sortable' => 'true','class' => 'mobile-table']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'complaints-table','responsive' => 'true','sortable' => 'true','class' => 'mobile-table']); ?>
                 <?php $__env->slot('header', null, []); ?> 
                    <tr>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-300 uppercase text-xs tracking-wider">
                            ID
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-300 uppercase text-xs tracking-wider">
                            Klacht
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-300 uppercase text-xs tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-300 uppercase text-xs tracking-wider">
                            Categorie
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-300 uppercase text-xs tracking-wider">
                            Datum
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-300 uppercase text-xs tracking-wider">
                            Acties
                        </th>
                    </tr>
                 <?php $__env->endSlot(); ?>
                
                 <?php $__env->slot('body', null, []); ?> 
                    <?php $__currentLoopData = $klachten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $klacht): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-gray-100 table-row-hover group">
                            <td class="p-4 align-middle" data-label="ID">
                                <span class="inline-flex items-center justify-center w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 text-white font-bold rounded-lg shadow-sm group-hover:shadow-md group-hover:scale-105 transition-all">
                                    <?php echo e($klacht->id); ?>

                                </span>
                            </td>
                            <td class="p-4 align-middle" data-label="Klacht">
                                <div class="max-w-xs">
                                    <p class="text-sm font-bold text-white truncate">
                                        <?php echo e($klacht->naam); ?>

                                    </p>
                                    <p class="text-sm text-gray-300 truncate font-medium">
                                        <?php echo e(Str::limit($klacht->beschrijving, 50)); ?>

                                    </p>
                                    <?php if($klacht->adres): ?>
                                        <p class="text-xs text-gray-400 truncate font-medium">
                                            📍 <?php echo e(Str::limit($klacht->adres, 30)); ?>

                                        </p>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="p-4 align-middle" data-label="Status">
                                <span class="inline-flex items-center rounded-xl px-3 py-1.5 text-xs font-bold shadow-sm
                                    <?php switch($klacht->status):
                                        case ('open'): ?>
                                            bg-gradient-to-r from-red-500 to-pink-600 text-white
                                            <?php break; ?>
                                        <?php case ('in_behandeling'): ?>
                                            bg-gradient-to-r from-amber-500 to-orange-600 text-white
                                            <?php break; ?>
                                        <?php case ('gesloten'): ?>
                                            bg-gradient-to-r from-emerald-500 to-green-600 text-white
                                            <?php break; ?>
                                        <?php default: ?>
                                            bg-gradient-to-r from-gray-500 to-gray-600 text-white
                                    <?php endswitch; ?>
                                ">
                                    <?php switch($klacht->status):
                                        case ('open'): ?>
                                            🔴 Nieuw
                                            <?php break; ?>
                                        <?php case ('in_behandeling'): ?>
                                            🟡 In Behandeling
                                            <?php break; ?>
                                        <?php case ('gesloten'): ?>
                                            🟢 Gesloten
                                            <?php break; ?>
                                        <?php default: ?>
                                            <?php echo e(ucfirst(str_replace('_', ' ', $klacht->status))); ?>

                                    <?php endswitch; ?>
                                </span>
                            </td>
                            <td class="p-4 align-middle" data-label="Categorie">
                                <span class="text-sm font-semibold text-gray-900">
                                    <?php switch($klacht->categorie):
                                        case ('straatverlichting'): ?>
                                            💡 Straatverlichting
                                            <?php break; ?>
                                        <?php case ('zwerfvuil'): ?>
                                            🗑️ Zwerfvuil
                                            <?php break; ?>
                                        <?php case ('groenvoorziening'): ?>
                                            🌳 Groenvoorziening
                                            <?php break; ?>
                                        <?php case ('wegdek'): ?>
                                            🛣️ Wegdek
                                            <?php break; ?>
                                        <?php case ('overig'): ?>
                                            📋 Overig
                                            <?php break; ?>
                                        <?php default: ?>
                                            <?php echo e(ucfirst($klacht->categorie)); ?>

                                    <?php endswitch; ?>
                                </span>
                            </td>
                            <td class="p-4 align-middle" data-label="Datum">
                                <span class="text-sm font-semibold text-gray-900">
                                    <?php echo e($klacht->created_at->format('d-m-Y H:i')); ?>

                                </span>
                            </td>
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0" data-label="Acties">
                                <div class="flex space-x-2">
                                    <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['variant' => 'ghost','size' => 'sm','href' => ''.e(route('admin.klacht.show', $klacht->id)).'','ariaLabel' => 'Bekijk klacht #'.e($klacht->id).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'ghost','size' => 'sm','href' => ''.e(route('admin.klacht.show', $klacht->id)).'','aria-label' => 'Bekijk klacht #'.e($klacht->id).'']); ?>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $attributes = $__attributesOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__attributesOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $component = $__componentOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__componentOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
                                    <?php if($klacht->latitude && $klacht->longitude): ?>
                                        <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['variant' => 'ghost','size' => 'sm','href' => ''.e(route('admin.kaart')).'?klacht='.e($klacht->id).'','ariaLabel' => 'Bekijk klacht #'.e($klacht->id).' op kaart','class' => 'text-green-600 hover:text-green-700']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'ghost','size' => 'sm','href' => ''.e(route('admin.kaart')).'?klacht='.e($klacht->id).'','aria-label' => 'Bekijk klacht #'.e($klacht->id).' op kaart','class' => 'text-green-600 hover:text-green-700']); ?>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $attributes = $__attributesOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__attributesOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $component = $__componentOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__componentOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 <?php $__env->endSlot(); ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal793d2b22631f88b8a3d00569a12acf88)): ?>
<?php $attributes = $__attributesOriginal793d2b22631f88b8a3d00569a12acf88; ?>
<?php unset($__attributesOriginal793d2b22631f88b8a3d00569a12acf88); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal793d2b22631f88b8a3d00569a12acf88)): ?>
<?php $component = $__componentOriginal793d2b22631f88b8a3d00569a12acf88; ?>
<?php unset($__componentOriginal793d2b22631f88b8a3d00569a12acf88); ?>
<?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if($klachten->hasPages()): ?>
                <div class="px-6 py-4 border-t border-border">
                    <?php echo e($klachten->appends(request()->query())->links()); ?>

                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="px-6 py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-lg font-bold text-gray-900">Geen klachten gevonden</h3>
                <p class="mt-1 text-sm font-medium text-gray-700">
                    <?php if(request()->hasAny(['search', 'status', 'categorie'])): ?>
                        Probeer uw zoekcriteria aan te passen.
                    <?php else: ?>
                        Er zijn nog geen klachten ingediend.
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script type="module">
    import AdminDashboard from '/resources/js/components/admin-dashboard.js';
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search input debounce (optional)
        const searchInput = document.getElementById('search');
        let searchTimeout;
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    if (this.value.length >= 3 || this.value.length === 0) {
                        const form = document.getElementById('filter-form');
                        // Ensure the form action includes the #results anchor
                        if (!form.action.includes('#results')) {
                            form.action = form.action + '#results';
                        }
                        form.submit();
                    }
                }, 500);
            });
        }

        // Handle personal data deletion with confirmation
        const deleteForm = document.getElementById('delete-personal-data-form');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('delete_email').value;
                const confirmed = document.getElementById('confirm_deletion').checked;
                
                if (!email || !confirmed) {
                    alert('Vul alle velden in en bevestig de verwijdering.');
                    return;
                }
                
                if (confirm(`WAARSCHUWING: U staat op het punt om ALLE persoonlijke gegevens voor "${email}" permanent te verwijderen.\n\nDit kan NIET ongedaan worden gemaakt!\n\nWeet u zeker dat u wilt doorgaan?`)) {
                    // Create and submit form to delete endpoint
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '<?php echo e(route("admin.personal-data.delete")); ?>';
                    
                    // Add CSRF token
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '<?php echo e(csrf_token()); ?>';
                    form.appendChild(csrfToken);
                    
                    // Add method override for DELETE
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';
                    form.appendChild(methodField);
                    
                    // Add email field
                    const emailField = document.createElement('input');
                    emailField.type = 'hidden';
                    emailField.name = 'email';
                    emailField.value = email;
                    form.appendChild(emailField);
                    
                    // Add confirmation field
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>