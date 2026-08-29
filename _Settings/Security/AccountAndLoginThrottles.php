<?php

############################################################
# ACCOUNT & LOGIN THROTTLES (not part of wgRateLimits)
############################################################

# Periodically send a pingback to https://www.mediawiki.org/ with basic data
# about this MediaWiki instance. The Wikimedia Foundation shares this data
# with MediaWiki developers to help guide future development efforts.
$wgPingback = false;

# Login throttle - Protect against brute-force attacks
$wgPasswordAttemptThrottle = [
	// Short term limit.
	[ 'count' => 5, 'seconds' => 300 ],
	// Long term limit.
	// We need to balance the risk of somebody using this as a DoS attack to lock someone out of their account, and someone doing a brute force attack.
	[ 'count' => 150, 'seconds' => 60 * 60 * 48 ],
];

# Account creation throttle - Prevent mass account creation
$wgAccountCreationThrottle = 5;   # 5 accounts per IP per day

# If set to true, all blocked users will be signed out and future attempts to sign in will fail.
$wgBlockDisablesLogin = true;

?>