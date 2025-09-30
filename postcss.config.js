export default {
  plugins: {
    tailwindcss: {},
    ...(process.env.NODE_ENV === 'production' ? {
      'autoprefixer': {},
      'cssnano': {
        preset: ['default', {
          discardComments: {
            removeAll: true,
          },
          normalizeWhitespace: true,
          reduceIdents: false, // Keep class names for debugging
          zindex: false, // Don't optimize z-index values
          mergeLonghand: true,
          mergeRules: true,
          minifyFontValues: true,
          minifyGradients: true,
          minifyParams: true,
          minifySelectors: true,
          normalizeCharset: true,
          normalizeDisplayValues: true,
          normalizePositions: true,
          normalizeRepeatStyle: true,
          normalizeString: true,
          normalizeTimingFunctions: true,
          normalizeUnicode: true,
          normalizeUrl: true,
          orderedValues: true,
          reduceInitial: true,
          reduceTransforms: true,
          svgo: {
            plugins: [
              {
                name: 'preset-default',
                params: {
                  overrides: {
                    removeViewBox: false,
                  },
                },
              },
            ],
          },
          calc: {
            precision: 3,
          },
        }],
      },
      '@fullhuman/postcss-purgecss': {
        content: [
          './resources/views/**/*.blade.php',
          './resources/js/**/*.js',
          './resources/js/components/**/*.js',
        ],
        defaultExtractor: content => content.match(/[\w-/:]+(?<!:)/g) || [],
        safelist: {
          standard: [
            // Preserve dynamic classes
            /^bg-(primary|secondary|destructive|muted|accent)(-foreground)?$/,
            /^text-(primary|secondary|destructive|muted|accent)(-foreground)?$/,
            /^border-(primary|secondary|destructive|muted|accent)(-foreground)?$/,
            /^hover:(bg|text|border)-(primary|secondary|destructive|muted|accent)(-foreground)?$/,
            /^focus:(bg|text|border)-(primary|secondary|destructive|muted|accent)(-foreground)?$/,
            /^active:(bg|text|border)-(primary|secondary|destructive|muted|accent)(-foreground)?$/,
            // Animation classes
            /^animate-/,
            // State classes
            /^data-\[state=/,
            // Size variants
            /^(h|w|p|m|text|rounded)-(xs|sm|md|lg|xl|2xl|3xl|4xl|5xl)$/,
            // Leaflet map classes
            /^leaflet-/,
            // Laravel pagination classes
            /^page-/,
            // Notyf notification classes
            /^notyf/,
          ],
          deep: [
            // Preserve classes added by JavaScript
            /data-theme/,
            /loading/,
            /error/,
            /success/,
            /warning/,
            /info/,
          ],
          greedy: [
            // Preserve component variants
            /button--/,
            /input--/,
            /card--/,
            /alert--/,
          ]
        },
        // Skip purging for certain files
        rejected: true,
        printRejected: process.env.NODE_ENV === 'development',
      }
    } : {})
  }
};