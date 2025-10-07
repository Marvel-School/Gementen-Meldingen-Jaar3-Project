/**
 * Location and Geocoding functionality for Gemeente Klachtensysteem
 * Handles GPS location detection and address geocoding via Nominatim API
 */

class LocationManager {
    constructor() {
        this.nominatimBaseUrl = 'https://nominatim.openstreetmap.org';
        this.geocodeCache = new Map();
        this.currentPosition = null;
        this.watchId = null;
        
        // Bind methods to maintain context
        this.getCurrentLocation = this.getCurrentLocation.bind(this);
        this.geocodeAddress = this.geocodeAddress.bind(this);
        this.reverseGeocode = this.reverseGeocode.bind(this);
    }

    /**
     * Get current GPS location with enhanced error handling
     * @param {Object} options - Geolocation options
     * @returns {Promise} Promise resolving to position object
     */
    getCurrentLocation(options = {}) {
        return new Promise((resolve, reject) => {
            // Check if geolocation is supported
            if (!navigator.geolocation) {
                reject(new Error('GEOLOCATION_NOT_SUPPORTED'));
                return;
            }

            const defaultOptions = {
                enableHighAccuracy: true,
                timeout: 30000, // Increased to 30 seconds for better accuracy
                maximumAge: 0 // Always get fresh location, don't use cached
            };

            const finalOptions = { ...defaultOptions, ...options };

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    this.currentPosition = {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        accuracy: position.coords.accuracy,
                        timestamp: position.timestamp
                    };
                    resolve(this.currentPosition);
                },
                (error) => {
                    let errorType;
                    switch (error.code) {
                        case error.PERMISSION_DENIED:
                            errorType = 'PERMISSION_DENIED';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorType = 'POSITION_UNAVAILABLE';
                            break;
                        case error.TIMEOUT:
                            errorType = 'TIMEOUT';
                            break;
                        default:
                            errorType = 'UNKNOWN_ERROR';
                    }
                    reject(new Error(errorType));
                },
                finalOptions
            );
        });
    }

    /**
     * Watch position changes
     * @param {Function} callback - Callback function for position updates
     * @param {Object} options - Geolocation options
     * @returns {number} Watch ID
     */
    watchPosition(callback, options = {}) {
        if (!navigator.geolocation) {
            throw new Error('GEOLOCATION_NOT_SUPPORTED');
        }

        const defaultOptions = {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 60000 // 1 minute
        };

        const finalOptions = { ...defaultOptions, ...options };

        this.watchId = navigator.geolocation.watchPosition(
            (position) => {
                this.currentPosition = {
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude,
                    accuracy: position.coords.accuracy,
                    timestamp: position.timestamp
                };
                callback(this.currentPosition);
            },
            (error) => {
                callback(null, error);
            },
            finalOptions
        );

        return this.watchId;
    }

    /**
     * Stop watching position
     */
    clearWatch() {
        if (this.watchId !== null) {
            navigator.geolocation.clearWatch(this.watchId);
            this.watchId = null;
        }
    }

    /**
     * Geocode an address to coordinates using Nominatim API
     * @param {string} address - Address to geocode
     * @param {Object} options - Geocoding options
     * @returns {Promise} Promise resolving to geocoding results
     */
    async geocodeAddress(address, options = {}) {
        if (!address || address.trim().length === 0) {
            throw new Error('INVALID_ADDRESS');
        }

        const trimmedAddress = address.trim();
        
        // Check cache first
        if (this.geocodeCache.has(trimmedAddress)) {
            return this.geocodeCache.get(trimmedAddress);
        }

        const defaultOptions = {
            countrycodes: 'nl', // Limit to Netherlands
            limit: 5,
            format: 'json',
            addressdetails: 1
        };

        const finalOptions = { ...defaultOptions, ...options };

        try {
            const params = new URLSearchParams({
                q: trimmedAddress,
                ...finalOptions
            });

            const response = await fetch(`${this.nominatimBaseUrl}/search?${params}`, {
                headers: {
                    'User-Agent': 'Gemeente-Klachtensysteem/1.0'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP_ERROR_${response.status}`);
            }

            const data = await response.json();

            if (!data || data.length === 0) {
                throw new Error('NO_RESULTS_FOUND');
            }

            const results = data.map(item => ({
                latitude: parseFloat(item.lat),
                longitude: parseFloat(item.lon),
                displayName: item.display_name,
                address: item.address || {},
                importance: parseFloat(item.importance || 0),
                type: item.type,
                class: item.class
            }));

            // Cache the results
            this.geocodeCache.set(trimmedAddress, results);

            return results;
        } catch (error) {
            if (error.name === 'TypeError' && error.message.includes('fetch')) {
                console.warn('Geocoding network error (expected in some environments):', error);
                throw new Error('NETWORK_ERROR');
            }
            console.warn('Geocoding error:', error);
            throw error;
        }
    }

    /**
     * Reverse geocode coordinates to address using Nominatim API
     * @param {number} latitude - Latitude coordinate
     * @param {number} longitude - Longitude coordinate
     * @param {Object} options - Reverse geocoding options
     * @returns {Promise} Promise resolving to address information
     */
    async reverseGeocode(latitude, longitude, options = {}) {
        if (!this.isValidCoordinate(latitude, longitude)) {
            throw new Error('INVALID_COORDINATES');
        }

        const cacheKey = `${latitude.toFixed(6)},${longitude.toFixed(6)}`;
        
        // Check cache first
        if (this.geocodeCache.has(cacheKey)) {
            return this.geocodeCache.get(cacheKey);
        }

        const defaultOptions = {
            format: 'json',
            addressdetails: 1,
            zoom: 18
        };

        const finalOptions = { ...defaultOptions, ...options };

        try {
            const params = new URLSearchParams({
                lat: latitude.toString(),
                lon: longitude.toString(),
                ...finalOptions
            });

            const response = await fetch(`${this.nominatimBaseUrl}/reverse?${params}`, {
                headers: {
                    'User-Agent': 'Gemeente-Klachtensysteem/1.0'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP_ERROR_${response.status}`);
            }

            const data = await response.json();

            if (!data || data.error) {
                throw new Error('NO_RESULTS_FOUND');
            }

            const result = {
                latitude: parseFloat(data.lat),
                longitude: parseFloat(data.lon),
                displayName: data.display_name,
                address: data.address || {},
                type: data.type,
                class: data.class
            };

            // Cache the result
            this.geocodeCache.set(cacheKey, result);

            return result;
        } catch (error) {
            if (error.name === 'TypeError' && error.message.includes('fetch')) {
                console.warn('Reverse geocoding network error (expected in some environments):', error);
                throw new Error('NETWORK_ERROR');
            }
            console.warn('Reverse geocoding error:', error);
            throw error;
        }
    }

    /**
     * Validate coordinates
     * @param {number} latitude - Latitude coordinate
     * @param {number} longitude - Longitude coordinate
     * @returns {boolean} True if coordinates are valid
     */
    isValidCoordinate(latitude, longitude) {
        return (
            typeof latitude === 'number' &&
            typeof longitude === 'number' &&
            !isNaN(latitude) &&
            !isNaN(longitude) &&
            latitude >= -90 &&
            latitude <= 90 &&
            longitude >= -180 &&
            longitude <= 180
        );
    }

    /**
     * Calculate distance between two coordinates using Haversine formula
     * @param {number} lat1 - First latitude
     * @param {number} lon1 - First longitude
     * @param {number} lat2 - Second latitude
     * @param {number} lon2 - Second longitude
     * @returns {number} Distance in meters
     */
    calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000; // Earth's radius in meters
        const φ1 = lat1 * Math.PI / 180;
        const φ2 = lat2 * Math.PI / 180;
        const Δφ = (lat2 - lat1) * Math.PI / 180;
        const Δλ = (lon2 - lon1) * Math.PI / 180;

        const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
                  Math.cos(φ1) * Math.cos(φ2) *
                  Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

        return R * c;
    }

    /**
     * Get formatted address string from address components
     * @param {Object} address - Address components from Nominatim
     * @returns {string} Formatted address string
     */
    formatAddress(address) {
        if (!address) return '';

        const parts = [];
        
        // Street and house number
        if (address.house_number && address.road) {
            parts.push(`${address.road} ${address.house_number}`);
        } else if (address.road) {
            parts.push(address.road);
        }

        // City
        if (address.city || address.town || address.village) {
            parts.push(address.city || address.town || address.village);
        }

        // Postal code
        if (address.postcode) {
            parts.push(address.postcode);
        }

        return parts.join(', ');
    }

    /**
     * Clear geocoding cache
     */
    clearCache() {
        this.geocodeCache.clear();
    }

    /**
     * Get current cached position
     * @returns {Object|null} Current position or null
     */
    getCurrentCachedPosition() {
        return this.currentPosition;
    }
}

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = LocationManager;
} else {
    window.LocationManager = LocationManager;
}

export default LocationManager;