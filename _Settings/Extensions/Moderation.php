<?php

# settings for https://www.mediawiki.org/wiki/Extension:Moderation

# Configuration for automatic creation of temporary accounts on page save. This can be enabled to avoid exposing the IP addresses of casual editors who do not explicitly create an account. 
$wgAutoCreateTempUser['enabled'] = false;

# If set to false, then new edits are applied as usual (not sent to moderation).
$wgModerationEnable = true;

# Time (in seconds) after which rejected edit could no longer be approved. Note: old rejected edits are NOT deleted (moderators can always look at them in Rejected folder even if this time has elapsed)
# $wgModerationTimeToOverrideRejection = 1209600;

#  	If set to an array of namespace numbers (e.g. $wgModerationOnlyInNamespaces = [ NS_MAIN, NS_FILE ];), moderation is only enabled in these namespaces (edits in other namespaces will bypass moderation)
$wgModerationOnlyInNamespaces = [];

# If set to an array of namespace numbers (e.g. $wgModerationIgnoredInNamespaces = [ NS_MAIN, NS_FILE ];), non-automoderated users can bypass moderation in these namespaces.
$wgModerationIgnoredInNamespaces = [];

# If true, notification email will be sent to $wgModerationEmail (e.g. $wgModerationEmail = 'send.to.this.address@example.com';) each time an edit is queued for moderation. 
$wgModerationNotificationEnable = false;
$wgModerationEmail = "";

# If true, only notify about new pages (but not about edits in existing pages).
$wgModerationNotificationNewOnly = false;

# If true, Preview link is shown on Special:Moderation. 
$wgModerationPreviewLink = false;

# If true, moderators can modify the text of pending changes before Approving. 
$wgModerationEnableEditChange = false;

?>