<?php $__env->startSection('title', 'Data Beheer - Admin - Gemeente Klachtensysteem'); ?>
<?php $__env->startSection('meta-description', 'Beheer persoonsgegevens conform AVG/GDPR wetgeving'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Modern animated background */
    .gdpr-bg {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        min-height: 100vh;
        overflow: hidden;
    }
    
    .gdpr-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
        animation: backgroundShift 20s ease-in-out infinite;
        pointer-events: none;
    }
    
    @keyframes backgroundShift {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-20px, 20px) scale(1.05); }
    }
    
    /* Modern card with shine effect */
    .gdpr-card {
        position: relative;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.98) 100%);
        border: 1px solid rgba(148, 163, 184, 0.15);
        box-shadow: 
            0 10px 40px rgba(0, 0, 0, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        transition: all 0.3s ease;
    }
    
    .gdpr-card:hover {
        box-shadow: 
            0 20px 60px rgba(0, 0, 0, 0.4),
            0 0 0 1px rgba(59, 130, 246, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
    }
    
    /* Shimmer button effect */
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
    
    .btn-danger-shimmer {
        background: linear-gradient(90deg, 
            rgba(239, 68, 68, 1) 0%, 
            rgba(248, 113, 113, 1) 25%,
            rgba(252, 165, 165, 1) 50%,
            rgba(248, 113, 113, 1) 75%,
            rgba(239, 68, 68, 1) 100%
        );
        background-size: 200% auto;
        transition: all 0.3s ease;
    }
    
    .btn-danger-shimmer:hover {
        animation: shimmer 2s linear infinite;
        box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="gdpr-bg p-6">
    <!-- Page Header -->
    <div class="mb-12 relative">
        <div class="flex items-center space-x-5 mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-purple-600 to-indigo-700 rounded-2xl flex items-center justify-center shadow-2xl shadow-blue-500/40 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                <svg class="w-8 h-8 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-5xl font-black text-white tracking-tight flex items-center gap-3">
                    Data Beheer
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">
                        AVG/GDPR
                    </span>
                </h1>
                <p class="text-xl text-gray-300 font-medium mt-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Beheer persoonsgegevens en privacy compliance
                </p>
            </div>
        </div>
    </div>

    <!-- Info Banner -->
    <div class="mb-10 gdpr-card rounded-2xl p-8">
        <div class="flex items-start space-x-5">
            <div class="flex-shrink-0">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-xl shadow-blue-500/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                    <svg class="w-7 h-7 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div>
                <h2 class="text-2xl font-black text-white mb-3 flex items-center gap-2">
                    Over Data Management
                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">
                        INFO
                    </span>
                </h2>
                <p class="text-gray-300 leading-relaxed text-lg">
                    Deze tools helpen u te voldoen aan de Algemene Verordening Gegevensbescherming (AVG/GDPR). 
                    Burgers hebben het recht om hun gegevens in te zien, te corrigeren of te laten verwijderen.
                </p>
            </div>
        </div>
    </div>

    <!-- GDPR Tools Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
        <!-- Export Personal Data -->
        <div class="gdpr-card rounded-2xl p-8">
            <div class="flex items-start space-x-4 mb-6">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-xl shadow-blue-500/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                    <svg class="w-7 h-7 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-white mb-2">Gegevens Exporteren</h3>
                    <p class="text-sm text-gray-400 font-medium">Download alle data van een gebruiker in JSON formaat</p>
                </div>
            </div>
            
            <form action="<?php echo e(route('admin.personal-data.export')); ?>" method="GET" class="space-y-5">
                <div>
                    <label for="export_email" class="block text-sm font-bold text-gray-300 mb-3 uppercase tracking-wider">E-mailadres</label>
                    <input 
                        type="email" 
                        id="export_email" 
                        name="email" 
                        required
                        placeholder="gebruiker@example.com"
                        class="w-full px-5 py-4 bg-slate-900/80 border-2 border-slate-700/50 focus:border-blue-500 rounded-xl transition-all text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 backdrop-blur-sm font-medium"
                    />
                </div>
                <button type="submit" class="w-full px-6 py-4 btn-shimmer text-white font-bold rounded-xl shadow-2xl shadow-blue-500/40 inline-flex items-center justify-center gap-2 hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                    </svg>
                    Exporteren
                </button>
            </form>
        </div>

        <!-- Delete Personal Data -->
        <div class="gdpr-card rounded-2xl p-8 border-2 border-red-600/30">
            <div class="flex items-start space-x-4 mb-6">
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-rose-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-xl shadow-red-500/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                    <svg class="w-7 h-7 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-white mb-2">Gegevens Verwijderen</h3>
                    <p class="text-sm text-red-300 font-medium">Permanent en onomkeerbaar verwijderen van gebruikersgegevens</p>
                </div>
            </div>
            
            <form id="delete-personal-data-form" class="space-y-5">
                <div>
                    <label for="delete_email" class="block text-sm font-bold text-gray-300 mb-3 uppercase tracking-wider">E-mailadres</label>
                    <input 
                        type="email" 
                        id="delete_email" 
                        name="email" 
                        required
                        placeholder="gebruiker@example.com"
                        class="w-full px-5 py-4 bg-slate-900/80 border-2 border-red-600/50 focus:border-red-500 rounded-xl transition-all text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500/30 backdrop-blur-sm font-medium"
                    />
                </div>
                <div class="flex items-start space-x-3 p-4 bg-red-900/20 rounded-xl border-2 border-red-700/50">
                    <input type="checkbox" 
                           id="confirm_deletion" 
                           name="confirm_deletion" 
                           required
                           class="mt-1 h-5 w-5 text-red-600 focus:ring-red-500 border-red-600 rounded bg-slate-900">
                    <label for="confirm_deletion" class="text-sm text-red-200 font-semibold leading-relaxed">
                        Ik bevestig dat ik alle gegevens permanent wil verwijderen. Deze actie kan niet ongedaan worden gemaakt.
                    </label>
                </div>
                <button type="submit" class="w-full px-6 py-4 btn-danger-shimmer text-white font-bold rounded-xl shadow-2xl shadow-red-500/40 inline-flex items-center justify-center gap-2 hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Permanent Verwijderen
                </button>
            </form>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Data Retention Info -->
        <div class="gdpr-card rounded-2xl p-7">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-amber-500/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                    <svg class="w-6 h-6 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-black text-white">Bewaartermijnen</h3>
            </div>
            <ul class="space-y-3 text-sm text-gray-300">
                <li class="flex items-start">
                    <span class="text-amber-400 mr-3 text-lg">•</span>
                    <span class="font-medium">Klachten: 6 maanden</span>
                </li>
                <li class="flex items-start">
                    <span class="text-amber-400 mr-3 text-lg">•</span>
                    <span class="font-medium">IP-adressen: 30 dagen (gehashed)</span>
                </li>
                <li class="flex items-start">
                    <span class="text-amber-400 mr-3 text-lg">•</span>
                    <span class="font-medium">Foto's: Zolang klacht actief</span>
                </li>
            </ul>
        </div>

        <!-- User Rights -->
        <div class="gdpr-card rounded-2xl p-7">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-purple-500/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                    <svg class="w-6 h-6 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-black text-white">Rechten Burgers</h3>
            </div>
            <ul class="space-y-3 text-sm text-gray-300">
                <li class="flex items-start">
                    <span class="text-purple-400 mr-3 text-lg">•</span>
                    <span class="font-medium">Recht op inzage</span>
                </li>
                <li class="flex items-start">
                    <span class="text-purple-400 mr-3 text-lg">•</span>
                    <span class="font-medium">Recht op rectificatie</span>
                </li>
                <li class="flex items-start">
                    <span class="text-purple-400 mr-3 text-lg">•</span>
                    <span class="font-medium">Recht op verwijdering</span>
                </li>
            </ul>
        </div>

        <!-- Security -->
        <div class="gdpr-card rounded-2xl p-7">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-green-500/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                    <svg class="w-6 h-6 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-black text-white">Beveiliging</h3>
            </div>
            <ul class="space-y-3 text-sm text-gray-300">
                <li class="flex items-start">
                    <span class="text-green-400 mr-3 text-lg">•</span>
                    <span class="font-medium">Versleutelde opslag</span>
                </li>
                <li class="flex items-start">
                    <span class="text-green-400 mr-3 text-lg">•</span>
                    <span class="font-medium">Toegangscontrole</span>
                </li>
                <li class="flex items-start">
                    <span class="text-green-400 mr-3 text-lg">•</span>
                    <span class="font-medium">Audit logging</span>
                </li>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
                    form.action = '<?php echo e(route('admin.personal-data.delete')); ?>';
                    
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/admin/gdpr.blade.php ENDPATH**/ ?>