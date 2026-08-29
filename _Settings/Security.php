<?php

############################################################
# SECURITY SETTINGS START
############################################################

define('SECURITY_INCLUDES_PATH', __DIR__ . '/Security/');

// foreach (glob(SECURITY_INCLUDES_PATH . "*.php") as $filename) {
//     require_once $filename;
// }

require_once SECURITY_INCLUDES_PATH . 'AccountAndLoginThrottles.php';
require_once SECURITY_INCLUDES_PATH . 'AccountReputationAndAutoconfirmation.php';
require_once SECURITY_INCLUDES_PATH . 'AnonymousAbuse.php';
require_once SECURITY_INCLUDES_PATH . 'CacheSettings.php';
require_once SECURITY_INCLUDES_PATH . 'CdnProxyAndIPSpoofing.php';
require_once SECURITY_INCLUDES_PATH . 'CoreHardeningAndXssMitigation.php';
require_once SECURITY_INCLUDES_PATH . 'DefaultUserOptions.php';
require_once SECURITY_INCLUDES_PATH . 'EmailSpoofing.php';
require_once SECURITY_INCLUDES_PATH . 'JobQueueAndDosMitigation.php';
require_once SECURITY_INCLUDES_PATH . 'PasswordPolicy.php';
require_once SECURITY_INCLUDES_PATH . 'Permission.php';
require_once SECURITY_INCLUDES_PATH . 'RateLimits.php';
require_once SECURITY_INCLUDES_PATH . 'Recovery.php';
require_once SECURITY_INCLUDES_PATH . 'RequestFloodingAndCacheBusting.php';
require_once SECURITY_INCLUDES_PATH . 'RestApiSettings.php';
require_once SECURITY_INCLUDES_PATH . 'RobotsAndCrawlBudget.php';
require_once SECURITY_INCLUDES_PATH . 'SpamAndVandalism.php';
require_once SECURITY_INCLUDES_PATH . 'SqlInjectionAndDbHardening.php';
require_once SECURITY_INCLUDES_PATH . 'UploadsAndMimeValidation.php';
require_once SECURITY_INCLUDES_PATH . 'UsernameSpoofing.php';

############################################################
# SECURITY SETTINGS END
############################################################

?>