<?php

############################################################
# SECURITY: CORE HARDENING & XSS/CSRF
############################################################

# Minimize HTML & JS attack surface
$wgRawHtml = false;

# Cookies & session hardening (CSRF/XSS/session hijacking
# Whether cookies should only be sent over HTTPS (Secure attribute of cookies, see section 4.1.2.5 in RFC 6265. 
$wgCookieSecure   = true; # HTTPS only

# Set the httpOnly flag on all cookies set by MediaWiki (to prevent access from JavaScript, see section 6.1.2.6 of RFC 6265.
$wgCookieHttpOnly = true; # No JS access

# This only applies to login cookies, since the correct value for other cookies depends on what kind of cookie it is. 
$wgCookieSameSite = "Strict"; # Prevents CSRF via external sites

# This variable determines the X-Frame-Options header to send on pages sensitive to clickjacking attacks, such as edit pages.
# This prevents those pages from being displayed in a frame or iframe
$wgEditPageFrameOptions = 'SAMEORIGIN';

# If you do not want your login to be persistent across Wikis running on the same server,
# and your installations all use the same database, you will need to modify the LocalSettings.php file 
$wgCookiePath = '/';

# Set to an explicit domain on the login cookies, e.g. thissubdomain.mydomain.org or .mydomain.org for all your subdomains.
# $wgCookieDomain = 'https://localhost';

?>