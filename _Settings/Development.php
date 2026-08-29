<?php

############################################################
# TEMP SETTINGS FOR DEVELOPMENT
############################################################

# allows the internal special page Special:RunJobs to be called via HTTP
$wgAllowSchemaUpdates = true;

# prevents the admin session from blocking the background job
$wgCreateInsecureSecrets = false;

# JS test interfaces - XSS risk
$wgEnableJavaScriptTest = true; 

# If set to true, MediaWiki will throw notices for some possible error conditions and for deprecated functions. 
$wgDevelopmentWarnings = true;

############################################################
# COOKIE SETTINGS
############################################################

# Whether cookies should only be sent over HTTPS (Secure attribute of cookies, see section 4.1.2.5 in RFC 6265. 
$wgCookieSecure   = true; # HTTPS only

# Set the httpOnly flag on all cookies set by MediaWiki (to prevent access from JavaScript, see section 6.1.2.6 of RFC 6265.
$wgCookieHttpOnly = true; # No JS access

# This only applies to login cookies, since the correct value for other cookies depends on what kind of cookie it is. 
$wgCookieSameSite = "Lax";

############################################################
# DEBUG SETTINGS
############################################################

# debug
// $wgDebugDumpSql = true;
$wgShowExceptionDetails = true;

$wgShowDebug = true;
$wgDebugToolbar = true;
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>