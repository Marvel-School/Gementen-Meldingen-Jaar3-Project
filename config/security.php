<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Rate Limiting Configuration
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting settings for different types of requests
    |
    */
    'rate_limiting' => [
        'complaints' => [
            'max_attempts' => (int) env('RATE_LIMIT_COMPLAINTS_MAX', 5),
            'decay_minutes' => (int) env('RATE_LIMIT_COMPLAINTS_DECAY', 60),
        ],
        'login' => [
            'max_attempts' => (int) env('RATE_LIMIT_LOGIN_MAX', 5),
            'decay_minutes' => (int) env('RATE_LIMIT_LOGIN_DECAY', 15),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Abuse Detection Configuration
    |--------------------------------------------------------------------------
    |
    | Configure abuse detection and prevention settings
    |
    */
    'abuse_detection' => [
        'rapid_fire_threshold' => (int) env('ABUSE_RAPID_FIRE_THRESHOLD', 10),
        'rapid_fire_window' => (int) env('ABUSE_RAPID_FIRE_WINDOW', 60), // seconds
        'temporary_block_threshold' => (int) env('ABUSE_TEMP_BLOCK_THRESHOLD', 20),
        'temporary_block_window' => (int) env('ABUSE_TEMP_BLOCK_WINDOW', 300), // 5 minutes
        'temporary_block_duration' => (int) env('ABUSE_TEMP_BLOCK_DURATION', 3600), // 1 hour
        'max_input_length' => (int) env('ABUSE_MAX_INPUT_LENGTH', 10000),
    ],

    /*
    |--------------------------------------------------------------------------
    | Privacy Configuration
    |--------------------------------------------------------------------------
    |
    | Configure privacy and data retention settings
    |
    */
    'privacy' => [
        'ip_hash_after_days' => (int) env('PRIVACY_IP_HASH_DAYS', 30),
        'data_retention_months' => (int) env('PRIVACY_DATA_RETENTION_MONTHS', 6),
    ],

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    |
    | Configure CSP directives for XSS protection
    |
    */
    'csp' => [
        // Development CSP (very permissive)
        'development' => [
            'default_src' => "'self' 'unsafe-inline' 'unsafe-eval' data: blob:",
            'script_src' => "'self' 'unsafe-inline' 'unsafe-eval' https: http: data: blob:",
            'style_src' => "'self' 'unsafe-inline' https: http: data: blob:",
            'font_src' => "'self' https: http: data: blob:",
            'img_src' => "'self' https: http: data: blob:",
            'connect_src' => "'self' https: http: ws: wss:",
            'frame_src' => "'self' https: http:",
            'object_src' => "'none'",
            'base_uri' => "'self'",
            'form_action' => "'self'"
        ],
        
        // Production CSP (more secure)
        'production' => [
            'default_src' => "'self'",
            'script_src' => "'self' 'unsafe-inline' https://unpkg.com https://cdn.jsdelivr.net",
            'style_src' => "'self' 'unsafe-inline' https://unpkg.com https://fonts.googleapis.com https://fonts.bunny.net",
            'font_src' => "'self' https://fonts.gstatic.com https://fonts.bunny.net data:",
            'img_src' => "'self' data: https: blob:",
            'connect_src' => "'self' https://nominatim.openstreetmap.org",
            'frame_src' => "'none'",
            'object_src' => "'none'",
            'base_uri' => "'self'",
            'form_action' => "'self'",
            'frame_ancestors' => "'none'",
            'upgrade_insecure_requests' => true,
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Headers
    |--------------------------------------------------------------------------
    |
    | Configure additional security headers
    |
    */
    'headers' => [
        'x_content_type_options' => 'nosniff',
        'x_frame_options' => 'DENY',
        'x_xss_protection' => '1; mode=block',
        'referrer_policy' => 'strict-origin-when-cross-origin',
        'permissions_policy' => 'geolocation=(self), camera=(), microphone=()',
    ],

    /*
    |--------------------------------------------------------------------------
    | Suspicious User Agent Patterns
    |--------------------------------------------------------------------------
    |
    | Patterns to detect potentially malicious user agents
    |
    */
    'suspicious_user_agents' => [
        'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget', 'python',
        'automated', 'script', 'test', 'scanner', 'exploit', 'hack'
    ],

    /*
    |--------------------------------------------------------------------------
    | Suspicious Input Patterns
    |--------------------------------------------------------------------------
    |
    | Patterns to detect potentially malicious input
    |
    */
    'suspicious_patterns' => [
        // XSS patterns
        '<script', 'javascript:', 'onload=', 'onerror=', 'onclick=',
        'eval(', 'document.cookie', 'window.location', 'alert(',
        
        // SQL injection patterns
        'SELECT * FROM', 'UNION SELECT', 'DROP TABLE', 'INSERT INTO',
        'DELETE FROM', 'UPDATE SET', '--', '/*', '*/',
        
        // Path traversal patterns
        '../../', '../../../', 'etc/passwd', 'etc/shadow',
        
        // Command injection patterns
        'cmd.exe', 'powershell', '/bin/sh', '/bin/bash', '&&', '||',
        
        // File inclusion patterns
        'php://input', 'php://filter', 'data://', 'file://',
    ],
];