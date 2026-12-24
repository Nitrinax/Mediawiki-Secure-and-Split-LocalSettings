<?php

# settings for https://www.mediawiki.org/wiki/Extension:AbuseFilter

# The maximum number of 'conditions' that can be used each time the filters are run against a change. (More complex filters require more 'conditions'). 
$wgAbuseFilterConditionLimit = 1000;

# he possible actions that can be taken by abuse filters. When adding a new action, check if it is restricted in $wgAbuseFilterActionRestrictions and,
# if it is, don't forget to add the abusefilter-modify-restricted right to the appropriate user groups. 
$wgAbuseFilterActions = [
    'throttle'          => true,
    'warn'              => true,
    'disallow'          => true,
    'blockautopromote'  => true,
    'block'             => true,
    'rangeblock'        => false,
    'degroup'           => false,
    'tag'               => true,
];

# Duration of blocks made by AbuseFilter.
$wgAbuseFilterBlockDuration = 'indefinite';

# Duration of blocks made by AbuseFilter on users who are not logged in. The value of $wgAbuseFilterBlockDuration will be used if this is not set. 
$wgAbuseFilterAnonBlockDuration = null;

# Whether to include IP in the abuse_filter_log 
$wgAbuseFilterLogIP = false;

# Allows to configure the extension to send hit notifications to Special:RecentChanges or UDP. Available options: rc, udp, rcandudp 
$wgAbuseFilterNotifications = false;

# Percent of matches over the total amount of actions in the observed period.
$wgAbuseFilterEmergencyDisableThreshold = [ 'default' => 0.05 ];

# Count of matches of the filter in the observed period.
$wgAbuseFilterEmergencyDisableCount = [ 'default' => 2 ];

# Age of the filter to take it into account. If the last edit of the filter is older than this number of seconds, the filter won't be throttled, unless it's already throttled.
$wgAbuseFilterEmergencyDisableAge = [ 'default' => 86400 ];

# Users must have the "abusefilter-modify-restricted" user right as well as "abusefilter-modify" in order to create or modify filters which carry out these actions. 
$wgAbuseFilterActionRestrictions = [
    'throttle'          => false,
    'warn'              => false,
    'disallow'          => false,
    'blockautopromote'  => true,
    'block'             => true,
    'rangeblock'        => true,
    'degroup'           => true,
    'tag'               => false,
];

# Require users to have 'abusefilter-modify-restricted' to use protected variables (like user_unnamed_ip)
$wgAbuseFilterProtectedVariables = [ 'user_unnamed_ip' ];

# Limit maximum filters per wiki to prevent performance degradation
$wgAbuseFilterMaxFilters = 100;

?>