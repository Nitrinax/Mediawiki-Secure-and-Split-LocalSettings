<?php

# Server name with protocol (HTTP or HTTPS) to use for links to the wiki from external locations, such as IRC feeds and email notifications. Must be fully qualified, even if $wgServer is protocol-relative. 
# $wgCanonicalServer = "";

# If enabled with "true", output a <link rel="canonical"> tag on every page, indicating the canonical URL of the page. 
# $wgEnableCanonicalServerLink =

# Internal server name as known to Varnish (or other CDN servers), if different from $wgServer. e.g.:
# $wgInternalServer =

# If this configuration parameter is set to true when receiving an insecure HTTP request, it will always redirect to HTTPS.
# This overrides and disables the preferhttps user preference, and it overrides $wgSecureLogin. 
$wgForceHTTPS = true;

# If this is set on, all future revisions will be compressed on page save, but only if zlib support is available and enabled in PHP. 
$wgCompressRevisions = true;

?>