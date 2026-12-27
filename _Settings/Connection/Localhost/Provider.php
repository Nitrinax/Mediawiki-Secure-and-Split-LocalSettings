<?php

############################################################
# SECURITY: CDN / PROXY / IP SPOOFING
############################################################

# This variable is about telling MediaWiki what are the individual IP addresses of each Proxy servers that serve content to your visitors. 
$wgCdnServers = [
    '127.0.0.1',
    '::1'
];
# CDN servers NOT allowed to purge (cache flood protection)
$wgCdnServersNoPurge = [
    '127.0.0.1',
    '::1'
];

# Allows to directly exempt an individual IP address or a list of IP addresses
$wgProxyWhitelist = [
    '127.0.0.1',
    '::1'
];

############################################################
# SECURITY: RATE LIMITS (EDIT / MOVE / API / MAILUSER / USER / NEWBIE / ANON)
############################################################

# Array of IPs/CIDR which should never trigger the rate limiter.
$wgRateLimitsExcludedIPs = [
    '127.0.0.1',
    '::1'
];

?>