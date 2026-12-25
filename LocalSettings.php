<?php

# Protect against web entry
if ( !defined( 'MEDIAWIKI' ) ) {
	exit;
}

## Uncomment this to disable output compression
# $wgDisableOutputCompression = true;

# This is the name of the site as displayed throughout the site. 
$wgSitename = "Your wiki site name";

# The name of the meta namespace (also known as the project namespace), used for pages regarding the wiki itself.
$wgMetaNamespace = "Your wiki meta namespace";

# setup your domain for the hostdetection script if the wiki runs online
$setDomain = "Your wiki online domain";

# defining settings path
define('SETTINGS_PATH', __DIR__ . '/_Settings/');

# paths
require_once SETTINGS_PATH . 'Paths.php';

# host is automatically detected
require_once SETTINGS_PATH . 'Server.php';

# connection
require_once SETTINGS_PATH . 'Connection.php';

# images
require_once SETTINGS_PATH . 'Images.php';

# keys
require_once SETTINGS_PATH . 'Keys.php';

# language
require_once SETTINGS_PATH . 'Language.php';

# timezone
require_once SETTINGS_PATH . 'Timezone.php';

# rights
require_once SETTINGS_PATH . 'Rights.php';

# wiki
require_once SETTINGS_PATH . 'Links.php';

# skins
require_once SETTINGS_PATH . 'Skins.php';

# extension
require_once SETTINGS_PATH . 'Extensions.php';

# parser
require_once SETTINGS_PATH . 'Parser.php';

# security settings 
require_once SETTINGS_PATH . 'Security.php';

# development settings 
#require_once SETTINGS_PATH . 'Development.php';

# maintenance settings
#require_once SETTINGS_PATH . 'Maintenance.php';

?>