<?php

########################################################################################################################
### START $wgArticlePath
########################################################################################################################

########################################################################################################################
### $wgArticlePath CANNOT be automatically derived from $_SERVER - at least not reliably.
###
### The reason: $wgArticlePath defines the format of the clean URLs for articles (e.g., /wiki/Main_Page).
### Whether these clean URLs work depends entirely on your web server's rewrite rules (.htaccess / nginx.conf) 
### and only you, as the administrator, know what those rules are. The script cannot inspect your server configuration.
###
### Therefore, you must set $wgArticlePath manually.
########################################################################################################################

# Works without rewrite rules and is active by default
# $wgArticlePath = $wgScriptPath . '/index.php?title=$1';

# Usually works without extra rewrite rules if $wgUsePathInfo = true;
# $wgArticlePath = $wgScriptPath . '/index.php/$1';

# OR when using mod_rewrite (.htaccess):
# $wgArticlePath = ($wgScriptPath === '' ? '/wikifolder' : $wgScriptPath) . '/$1'

########################################################################################################################
### END $wgArticlePath
########################################################################################################################

# defines the local file system path where user-uploaded files, such as images and documents, are physically stored
$wgUploadDirectory = "{$IP}/uploads";

# defines the relative or absolute URL path used to access uploaded files (like images and documents) from a web browser
$wgUploadPath = "{$wgScriptPath}/uploads";

# The URL path to static resources (images, scripts, etc.)
$wgResourceBasePath = $wgScriptPath;

# The URL of index.php, relative to the web document root. 
# $wgScript =

# The URL of the skins directory.
# $wgStylePath = "";

# The file system path to the skins directory.
# $wgStyleDirectory = "";

# The base URL path for thumbnails, to be used by thumb_handler.php
# $wgThumbPath = "";

# The URL path to rest.php.
# $wgRestPath = "";

# Explicitly declared "path" for cookies at the cookie domain
# $wgCookiePath = "";

# Directory where the cached pages will be saved when using server-side caching.
# $wgFileCacheDirectory = "";

# The local filesystem path to a temporary directory. 
# $wgTmpDirectory = "";

?>