<?php

# Localhost and HTTPS Detection
# $isLocal = (php_sapi_name() === 'cli') || 
#           in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true) || 
#           str_starts_with($_SERVER['REMOTE_ADDR'] ?? '', '127.');

# $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
#           (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

# MediaWiki server configuration
# $wgServer = ($isHttps ? 'https://' : 'http://') . ($isLocal ? ($_SERVER['HTTP_HOST'] ?? 'localhost') : $setDomain);

# Localhost and HTTPS Detection via URL
$host = $_SERVER['HTTP_HOST'] ?? '';

$isLocal = str_starts_with($host, 'localhost') || str_starts_with($host, '127.0.0.1');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
           (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

# MediaWiki server configuration
$wgServer = ($isHttps ? 'https://' : 'http://') . ($isLocal ? $host : $setDomain);

?>