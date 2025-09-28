/**
 * Lazy loading images for better performance
 * Optimized for complaint photo galleries
 */

class LazyImageLoader {
    constructor(options = {}) {
        this.options = {
            rootMargin: '50px',
            threshold: 0.1,
            loadingClass: 'lazy-loading',
            loadedClass: 'lazy-loaded',
            errorClass: 'lazy-error',
            ...options
        };

        this.observer = null;
        this.init();
    }

    init() {
        // Check for Intersection Observer support
        if ('IntersectionObserver' in window) {
            this.observer = new IntersectionObserver(
                this.handleIntersection.bind(this),
                {
                    rootMargin: this.options.rootMargin,
                    threshold: this.options.threshold
                }
            );

            // Observe all lazy images
            this.observeImages();
        } else {
            // Fallback for older browsers
            this.loadAllImages();
        }
    }

    observeImages() {
        const lazyImages = document.querySelectorAll('img[data-src], img[data-srcset]');
        lazyImages.forEach(img => {
            this.observer.observe(img);
        });
    }

    handleIntersection(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                this.loadImage(entry.target);
                this.observer.unobserve(entry.target);
            }
        });
    }

    loadImage(img) {
        // Add loading class
        img.classList.add(this.options.loadingClass);

        // Create a new image to preload
        const imageLoader = new Image();

        imageLoader.onload = () => {
            // Image loaded successfully
            this.applyImage(img, imageLoader);
            img.classList.remove(this.options.loadingClass);
            img.classList.add(this.options.loadedClass);
        };

        imageLoader.onerror = () => {
            // Image failed to load
            img.classList.remove(this.options.loadingClass);
            img.classList.add(this.options.errorClass);
            this.handleImageError(img);
        };

        // Start loading the image
        if (img.dataset.srcset) {
            imageLoader.srcset = img.dataset.srcset;
        }
        imageLoader.src = img.dataset.src;
    }

    applyImage(img, loadedImage) {
        // Apply the loaded image
        if (img.dataset.srcset) {
            img.srcset = img.dataset.srcset;
        }
        img.src = loadedImage.src;

        // Remove data attributes
        delete img.dataset.src;
        delete img.dataset.srcset;

        // Trigger custom event
        img.dispatchEvent(new CustomEvent('lazyloaded', {
            detail: { originalTarget: img }
        }));
    }

    handleImageError(img) {
        // Set a placeholder or error image
        img.src = this.createErrorPlaceholder();
        img.alt = 'Afbeelding kon niet worden geladen';
        
        // Trigger custom event
        img.dispatchEvent(new CustomEvent('lazyerror', {
            detail: { originalTarget: img }
        }));
    }

    createErrorPlaceholder() {
        // Create a simple SVG placeholder for failed images
        const svg = `
            <svg width="200" height="150" xmlns="http://www.w3.org/2000/svg">
                <rect width="100%" height="100%" fill="#f3f4f6"/>
                <text x="50%" y="50%" text-anchor="middle" dy=".3em" fill="#6b7280" font-family="Arial, sans-serif" font-size="14">
                    Afbeelding niet beschikbaar
                </text>
            </svg>
        `;
        return 'data:image/svg+xml;base64,' + btoa(svg);
    }

    loadAllImages() {
        // Fallback: load all images immediately
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => {
            this.loadImage(img);
        });
    }

    // Method to add new images to observation
    observe(img) {
        if (this.observer && img) {
            this.observer.observe(img);
        }
    }

    // Method to stop observing an image
    unobserve(img) {
        if (this.observer && img) {
            this.observer.unobserve(img);
        }
    }

    // Cleanup method
    destroy() {
        if (this.observer) {
            this.observer.disconnect();
            this.observer = null;
        }
    }
}

// Progressive enhancement for photo galleries
class PhotoGallery {
    constructor(container) {
        this.container = container;
        this.lazyLoader = new LazyImageLoader();
        this.init();
    }

    init() {
        this.setupLightbox();
        this.optimizeLayout();
    }

    setupLightbox() {
        // Simple lightbox functionality
        this.container.addEventListener('click', (e) => {
            if (e.target.tagName === 'IMG' && e.target.dataset.lightbox) {
                e.preventDefault();
                this.openLightbox(e.target);
            }
        });
    }

    openLightbox(img) {
        const lightbox = document.createElement('div');
        lightbox.className = 'lightbox-overlay';
        lightbox.innerHTML = `
            <div class="lightbox-content">
                <button class="lightbox-close" aria-label="Sluiten">&times;</button>
                <img src="${img.src}" alt="${img.alt}" class="lightbox-image">
                <div class="lightbox-caption">${img.alt || 'Klacht foto'}</div>
            </div>
        `;

        document.body.appendChild(lightbox);
        document.body.style.overflow = 'hidden';

        // Close lightbox handlers
        const closeBtn = lightbox.querySelector('.lightbox-close');
        closeBtn.addEventListener('click', () => this.closeLightbox(lightbox));
        
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                this.closeLightbox(lightbox);
            }
        });

        // Keyboard navigation
        const keyHandler = (e) => {
            if (e.key === 'Escape') {
                this.closeLightbox(lightbox);
                document.removeEventListener('keydown', keyHandler);
            }
        };
        document.addEventListener('keydown', keyHandler);
    }

    closeLightbox(lightbox) {
        document.body.style.overflow = '';
        lightbox.remove();
    }

    optimizeLayout() {
        // Optimize image layout for performance
        const images = this.container.querySelectorAll('img');
        images.forEach(img => {
            // Add loading="lazy" for native lazy loading support
            if (!img.loading) {
                img.loading = 'lazy';
            }

            // Add proper aspect ratio containers
            if (!img.parentElement.classList.contains('aspect-ratio-container')) {
                const wrapper = document.createElement('div');
                wrapper.className = 'aspect-ratio-container';
                img.parentNode.insertBefore(wrapper, img);
                wrapper.appendChild(img);
            }
        });
    }
}

// Auto-initialize for photo galleries
document.addEventListener('DOMContentLoaded', () => {
    // Initialize lazy loading for all images
    new LazyImageLoader();

    // Initialize photo galleries
    const galleries = document.querySelectorAll('.photo-gallery');
    galleries.forEach(gallery => {
        new PhotoGallery(gallery);
    });
});

export { LazyImageLoader, PhotoGallery };