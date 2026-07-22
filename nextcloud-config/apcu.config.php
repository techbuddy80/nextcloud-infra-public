<?php
// Local (per-process) cache layer. Complements Redis (distributed cache +
// locking) — does not replace it. Nextcloud automatically merges every
// *.config.php file found in config/ alongside the main config.php.
$CONFIG = [
    'memcache.local' => '\OC\Memcache\APCu',
];
