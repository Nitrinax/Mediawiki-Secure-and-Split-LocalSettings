<?php

# The base URL path.
#
# $wgScriptPath is automatically detected, no need to configure
#
if (isset($_SERVER['SCRIPT_NAME'])) {
    $wgScriptPath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    # For root installations, MediaWiki prefers an empty string.
    if ($wgScriptPath === '') {
        $wgScriptPath = '';
    }
} else {
    # Fallback for CLI – the path is irrelevant in this case, but we set it to an empty string
    $wgScriptPath = '';
}

?>