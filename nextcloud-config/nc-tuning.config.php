<?php
// Supplemental configuration, merged automatically by Nextcloud alongside
// the auto-generated config.php (Nextcloud loads every *.config.php file
// found in config/ and merges them — never edit the generated config.php
// directly, add another file here instead).
//
// Covers: trusted domains/proxies, reverse proxy protocol/host overrides,
// logging, and the maintenance window. PHP tuning, Redis, and APCu are
// handled in their own dedicated files (php/*.ini, apcu.config.php) and
// via the app service's environment variables in docker-compose.yml.

$CONFIG = [

    // --- Trusted domains -------------------------------------------------
    // Allowlist of hostnames Nextcloud will actually respond to. A request
    // arriving with any other Host header is rejected outright — this is
    // what prevents host-header-injection attacks from generating links
    // that point at an attacker-controlled domain.
    'trusted_domains' => [
        'cloud.example.com',
    ],

    // --- Trusted proxies --------------------------------------------------
    // Caddy is the only host allowed to claim "I'm forwarding this request
    // for someone else" via X-Forwarded-For. Docker's default bridge
    // network range covers the caddy container's IP without needing to
    // hardcode a specific address that could change on container restart.
    'trusted_proxies' => [
        '172.16.0.0/12',
    ],
    'forwarded_for_headers' => [
        'HTTP_X_FORWARDED_FOR',
    ],

    // --- Reverse proxy protocol / host overrides --------------------------
    // PHP-FPM only ever sees plain HTTP from Caddy (TLS is terminated
    // upstream, at Caddy and again at Cloudflare) — without these,
    // Nextcloud would generate http:// links internally for emails,
    // shared-file URLs, and client discovery responses.
    'overwriteprotocol' => 'https',
    'overwritehost' => 'cloud.example.com',
    'overwrite.cli.url' => 'https://cloud.example.com',

    // --- Maintenance window ------------------------------------------------
    // UTC hour at which background maintenance (update checks, cleanup
    // jobs) prefers to run — set to a low-traffic hour for this household
    // rather than leaving Nextcloud's default of midnight UTC, which may
    // land in the middle of the day depending on your timezone.
    'maintenance_window_start' => 1,

    // --- Logging -----------------------------------------------------------
    // File-based logging, kept inside the data bind-mount so it survives
    // container recreation and is visible from the host without exec-ing
    // into the container.
    'log_type' => 'file',
    'logfile' => '/var/www/html/data/nextcloud.log',
    'loglevel' => 2, // 0=debug 1=info 2=warning 3=error 4=fatal
    'logtimezone' => 'UTC',

    // --- Misc ----------------------------------------------------------
    // Improves phone-number parsing/validation defaults in contacts and
    // two-factor SMS setup flows, if ever used.
    'default_phone_region' => 'US',
];
