<?php

# Localhost and HTTPS Detection
$host = $_SERVER['HTTP_HOST'] ?? '';

$isLocal = str_starts_with($host, 'localhost') || str_starts_with($host, '127.0.0.1');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
           (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

# MediaWiki server configuration
$cleanDomain = preg_replace('#^https?://#i', '', $setDomain);
$wgServer = ($isHttps ? 'https://' : 'http://') . ($isLocal ? ($host ?: 'localhost') : $cleanDomain);

?>