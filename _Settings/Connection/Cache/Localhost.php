<?php

## Shared memory settings
$wgMainCacheType = CACHE_DB;
$wgParserCacheType = CACHE_DB;
$wgMessageCacheType = CACHE_DB;
$wgAnonSessionCacheType = CACHE_DB;
$wgLanguageConverterCacheType = CACHE_DB;
$wgSessionCacheType = CACHE_DB;

$wgMemCachedServers = [];
$wgUseLocalMessageCache = true;
$wgEnableSidebarCache = true;

## Set $wgCacheDirectory to a writable directory on the web server
## to make your wiki go slightly faster. The directory should not
## be publicly accessible from the web.
$wgCacheDirectory = "$IP/cache";

?>