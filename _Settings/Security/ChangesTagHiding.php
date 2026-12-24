<?php

############################################################
# CHANGES TAG HIDING
############################################################

# Maps a rights-restricted change tag name to the right(s) that can view it.
# Tags are only private if prefixed with 'mw-private-'.
# Anonymous visitors (*) and regular users ('user') will not see any of these tags.

$wgRestrictedTagViewRights = [
    // 1. Visible to moderators, patrollers, and admins (suspicious edits & new user review)
    'mw-private-suspicious-edit' => [ 'moderation', 'patrol', 'abusefilter-view-private' ],
    'mw-private-newbie-review'   => [ 'moderation', 'patrol', 'abusefilter-view-private' ],

    // 2. Visible to admins / filter managers only (silent security & abuse filters)
    'mw-private-spam-pattern'    => 'abusefilter-view-private',
    'mw-private-bot-behavior'    => 'abusefilter-view-private',
    'mw-private-sockpuppet'      => 'abusefilter-view-private',
    'mw-private-ban-evasion'     => 'abusefilter-view-private',
    'mw-private-escalation'      => 'abusefilter-view-private',
];

?>