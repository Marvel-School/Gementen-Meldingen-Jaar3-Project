/**
 * Service Worker Registration
 * Registers the service worker for offline functionality and caching
 */

// Register service worker if supported
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                console.log('Service Worker registered successfully:', registration.scope);
                
                // Check for updates
                registration.addEventListener('updatefound', () => {
                    const newWorker = registration.installing;
                    
                    newWorker.addEventListener('statechange', () => {
                        if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            // New version available
                            showUpdateNotification();
                        }
                    });
                });
            })
            .catch(error => {
                console.log('Service Worker registration failed:', error);
            });
    });

    // Listen for service worker messages
    navigator.serviceWorker.addEventListener('message', event => {
        if (event.data && event.data.type === 'CACHE_UPDATED') {
            console.log('Cache updated:', event.data.payload);
        }
    });
}

/**
 * Show update notification to user
 */
function showUpdateNotification() {
    // Create a simple notification
    const notification = document.createElement('div');
    notification.className = 'update-notification';
    notification.innerHTML = `
        <div class="bg-blue-600 text-white px-4 py-3 rounded-lg shadow-lg flex items-center justify-between">
            <span>Er is een nieuwe versie beschikbaar</span>
            <button onclick="refreshPage()" class="bg-white text-blue-600 px-3 py-1 rounded text-sm font-medium ml-4">
                Vernieuwen
            </button>
        </div>
    `;
    
    // Position the notification
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Auto-hide after 10 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 10000);
}

/**
 * Refresh page to load new version
 */
function refreshPage() {
    window.location.reload();
}

// Add CSS for notification animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .update-notification {
        font-family: system-ui, -apple-system, sans-serif;
    }
`;
document.head.appendChild(style);

export default function registerServiceWorker() {
    // This function is called from app.js if needed
    console.log('Service Worker registration module loaded');
}