<?php

## Shared memory settings
$wgMainCacheType = CACHE_DB;
$wgParserCacheType = CACHE_DB;
$wgMessageCacheType = CACHE_DB;
$wgAnonSessionCacheType = CACHE_DB;
$wgLanguageConverterCacheType = CACHE_DB;
$wgSessionCacheType = CACHE_DB;

# Array of memcached network servers, or unix socket pathnames using the PHP form (example) unix:///var/run/memcached/socket (for use with the memcached memory-based object store). 
$wgMemCachedServers = [];

# Set this to true to make a local copy of the message cache, for use in addition to $wgMessageCacheType.
$wgUseLocalMessageCache = true;

# If true, cache the sidebar navigation links.
$wgEnableSidebarCache = true;

## Set $wgCacheDirectory to a writable directory on the web server
## to make your wiki go slightly faster. The directory should not
## be publicly accessible from the web.
$wgCacheDirectory = "$IP/cache";

# Set to true to activate the server-side file cache. The cache consists of static HTML pages that are served to unregistered viewers to reduce database traffic. 
$wgUseFileCache = true;

# If you switch on server-side file caching $wgUseFileCache = true;, then you can use this variable to specify where the cached pages will be saved on your server filesystem. 
$wgFileCacheDirectory = "$IP/filecache";

?>