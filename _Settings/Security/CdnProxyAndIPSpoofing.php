<?php

############################################################
# SECURITY: CDN / PROXY / IP SPOOFING
############################################################

# Determines whether MediaWiki will trust an X-Forwarded-For (XFF) header specifying a private IP in requests from a trusted forwarding proxy.
$wgUsePrivateIPs = true;

# Allows to directly block an individual IP address or a list of IP addresses
$wgProxyList = [
    # --- TOR Exit Nodes (high abuse rate) ---
    '185.220.100.0/22',
    '185.220.101.0/24',
    '185.220.102.0/23',
    '185.220.103.0/24',

    # --- VPN Farms (used heavily for spam & brute-force) ---
    '198.98.48.0/20',     # Private Internet Access
    '104.244.72.0/22',    # Mysterium VPN
    '45.83.0.0/16',       # ProtonVPN
    '185.107.56.0/22',    # NordVPN exit nodes
    '185.156.172.0/22',   # Surfshark

    # --- Open Proxy Hosting Providers ---
    '23.224.0.0/12',      # ColoCrossing (massive abuse)
    '169.197.0.0/16',     # Hostwinds (open proxy abuse)
    '107.150.0.0/16',     # Wholesale Internet (botnet hosting)

    # --- Malware / Botnet Infrastructure (FireHOL Level 3) ---
    '46.17.96.0/20',      # Known malware C2 networks
    '91.214.44.0/22',     # Botnet command servers
    '185.244.0.0/16',     # High-risk malware distribution
    '45.134.0.0/16',      # Botnet / spam clusters

    # --- Spamhaus DROP (Do not route or peer) ---
    '185.129.0.0/16',     # Spamhaus DROP list
    '103.224.0.0/16',     # Spamhaus DROP (Asia spam clusters)
];

?>