/**
 * Enhanced Service Worker for Gemeente Klachtensysteem
 * Provides optimized caching, offline functionality, and performance monitoring
 */

const CACHE_NAME = 'gemeente-klachten-v2';
const STATIC_CACHE = 'static-v2';
const DYNAMIC_CACHE = 'dynamic-v2';
const IMAGE_CACHE = 'images-v2';
const API_CACHE = 'api-v2';

// Cache versioning for updates
const CACHE_VERSION = '2.0.0';

// Assets to cache immediately
const STATIC_ASSETS = [
    '/',
    '/klacht/create',
    '/manifest.json',
    '/build/assets/app.css',
    '/build/assets/app.js',
    '/offline.html'
];

// Cache strategies configuration
const CACHE_STRATEGIES = {
    static: { maxAge: 7 * 24 * 60 * 60 * 1000 }, // 7 days
    dynamic: { maxAge: 24 * 60 * 60 * 1000 }, // 1 day
    images: { maxAge: 30 * 24 * 60 * 60 * 1000 }, // 30 days
    api: { maxAge: 5 * 60 * 1000 } // 5 minutes
};

// Install event - cache static assets
self.addEventListener('install', event => {
    console.log('Service Worker installing...');
    
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then(cache => {
                console.log('Caching static assets');
                return cache.addAll(STATIC_ASSETS);
            })
            .catch(error => {
                console.error('Failed to cache static assets:', error);
            })
    );
    
    // Force activation of new service worker
    self.skipWaiting();
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
    console.log('Service Worker activating...');
    
    event.waitUntil(
        caches.keys()
            .then(cacheNames => {
                return Promise.all(
                    cacheNames.map(cacheName => {
                        if (cacheName !== STATIC_CACHE && cacheName !== DYNAMIC_CACHE) {
                            console.log('Deleting old cache:', cacheName);
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
            .then(() => {
                // Take control of all pages
                return self.clients.claim();
            })
    );
});

// Fetch event - serve from cache or network
self.addEventListener('fetch', event => {
    const { request } = event;
    const url = new URL(request.url);
    
    // Skip non-GET requests
    if (request.method !== 'GET') {
        return;
    }
    
    // Skip admin routes (they need fresh data)
    if (url.pathname.startsWith('/admin')) {
        return;
    }
    
    // Skip API routes (they need fresh data)
    if (url.pathname.startsWith('/api')) {
        return;
    }
    
    event.respondWith(
        caches.match(request)
            .then(cachedResponse => {
                if (cachedResponse) {
                    // Return cached version
                    return cachedResponse;
                }
                
                // Not in cache, fetch from network
                return fetch(request)
                    .then(networkResponse => {
                        // Don't cache if not successful
                        if (!networkResponse || networkResponse.status !== 200) {
                            return networkResponse;
                        }
                        
                        // Clone the response
                        const responseToCache = networkResponse.clone();
                        
                        // Determine which cache to use
                        const cacheName = isStaticAsset(request) ? STATIC_CACHE : DYNAMIC_CACHE;
                        
                        // Cache the response
                        caches.open(cacheName)
                            .then(cache => {
                                cache.put(request, responseToCache);
                            });
                        
                        return networkResponse;
                    })
                    .catch(error => {
                        console.error('Fetch failed:', error);
                        
                        // Return offline page for navigation requests
                        if (request.mode === 'navigate') {
                            return caches.match('/offline.html');
                        }
                        
                        throw error;
                    });
            })
    );
});

// Helper function to determine if request is for static asset
function isStaticAsset(request) {
    const url = new URL(request.url);
    const pathname = url.pathname;
    
    // Static file extensions
    const staticExtensions = ['.css', '.js', '.png', '.jpg', '.jpeg', '.gif', '.svg', '.ico', '.woff', '.woff2'];
    
    return staticExtensions.some(ext => pathname.endsWith(ext));
}

// Background sync for form submissions (if supported)
self.addEventListener('sync', event => {
    if (event.tag === 'complaint-submission') {
        event.waitUntil(
            syncComplaintSubmissions()
        );
    }
});

async function syncComplaintSubmissions() {
    try {
        // Get pending submissions from IndexedDB
        const pendingSubmissions = await getPendingSubmissions();
        
        for (const submission of pendingSubmissions) {
            try {
                const response = await fetch('/klacht', {
                    method: 'POST',
                    body: submission.data
                });
                
                if (response.ok) {
                    // Remove from pending submissions
                    await removePendingSubmission(submission.id);
                    
                    // Notify user of successful submission
                    self.registration.showNotification('Klacht ingediend', {
                        body: 'Uw klacht is succesvol ingediend.',
                        icon: '/icon-192x192.png',
                        badge: '/badge-72x72.png'
                    });
                }
            } catch (error) {
                console.error('Failed to sync submission:', error);
            }
        }
    } catch (error) {
        console.error('Background sync failed:', error);
    }
}

// IndexedDB helpers for offline functionality
async function getPendingSubmissions() {
    // Implementation would depend on IndexedDB setup
    return [];
}

async function removePendingSubmission(id) {
    // Implementation would depend on IndexedDB setup
}

// Push notification handling (for future use)
self.addEventListener('push', event => {
    if (!event.data) {
        return;
    }
    
    const data = event.data.json();
    
    const options = {
        body: data.body,
        icon: '/icon-192x192.png',
        badge: '/badge-72x72.png',
        data: data.url,
        actions: [
            {
                action: 'view',
                title: 'Bekijken'
            },
            {
                action: 'dismiss',
                title: 'Sluiten'
            }
        ]
    };
    
    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});

// Notification click handling
self.addEventListener('notificationclick', event => {
    event.notification.close();
    
    if (event.action === 'view' && event.notification.data) {
        event.waitUntil(
            clients.openWindow(event.notification.data)
        );
    }
});