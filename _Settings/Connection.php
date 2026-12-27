<?php

define('CONNECTION_SETTINGS_PATH', __DIR__ . '/Connection/');

# Load the corresponding configuration file using require_once.
if ($isLocal) {
    # Loads the local database and server settings
    require_once CONNECTION_SETTINGS_PATH . 'Localhost/Server.php';
    require_once CONNECTION_SETTINGS_PATH . 'Localhost/Database.php';
    require_once CONNECTION_SETTINGS_PATH . 'Localhost/Provider.php';
    require_once CONNECTION_SETTINGS_PATH . 'Localhost/Cache.php';
    require_once CONNECTION_SETTINGS_PATH . 'Localhost/Directory.php';
    require_once CONNECTION_SETTINGS_PATH . 'Localhost/Email.php';
    require_once CONNECTION_SETTINGS_PATH . 'Localhost/Tools.php';
} else {
    # Loads the production settings for the live server
    require_once CONNECTION_SETTINGS_PATH . 'Remote/Your Provider/Server.php';
    require_once CONNECTION_SETTINGS_PATH . 'Remote/Your Provider/Database.php';
    require_once CONNECTION_SETTINGS_PATH . 'Remote/Your Provider/Provider.php';
    require_once CONNECTION_SETTINGS_PATH . 'Remote/Your Provider/Cache.php';
    require_once CONNECTION_SETTINGS_PATH . 'Remote/Your Provider/Directory.php';
    require_once CONNECTION_SETTINGS_PATH . 'Remote/Your Provider/Email.php';
    require_once CONNECTION_SETTINGS_PATH . 'Remote/Your Provider/Tools.php';
}

# This variable determines whether the MediaWiki namespace is used to modify language files
$wgUseDatabaseMessages = true; 

?>