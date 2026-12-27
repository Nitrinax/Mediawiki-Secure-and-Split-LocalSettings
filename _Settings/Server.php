<?php

# Localhost and HTTPS Detection
$host = $_SERVER['HTTP_HOST'] ?? '';

$isLocal = str_starts_with($host, 'localhost') || str_starts_with($host, '127.0.0.1');

# MediaWiki server configuration
$cleanDomain = preg_replace('#^https?://#i', '', $setDomain);
$wgServer = 'https://' . ($isLocal ? ($host ?: 'localhost') : $cleanDomain);

?>