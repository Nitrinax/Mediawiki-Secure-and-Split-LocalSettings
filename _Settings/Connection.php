<?php

define('CONNECTION_SETTINGS_PATH', __DIR__ . '/Connection/');

// Load the corresponding configuration file using require_once.
if ($isLocal) {
    // Loads the local database and server settings
    require_once CONNECTION_SETTINGS_PATH . 'Server/Localhost.php';
    require_once CONNECTION_SETTINGS_PATH . 'Database/Localhost.php';
    require_once CONNECTION_SETTINGS_PATH . 'Provider/Localhost.php';
    require_once CONNECTION_SETTINGS_PATH . 'Cache/Localhost.php';
    require_once CONNECTION_SETTINGS_PATH . 'Directory/Localhost.php';
    require_once CONNECTION_SETTINGS_PATH . 'Email/Localhost.php';
    require_once CONNECTION_SETTINGS_PATH . 'Tools/Localhost.php';
} else {
    // Loads the production settings for the live server
    require_once CONNECTION_SETTINGS_PATH . 'Server/YourProviderName.php';
    require_once CONNECTION_SETTINGS_PATH . 'Database/YourProviderName.php';
    require_once CONNECTION_SETTINGS_PATH . 'Provider/YourProviderName.php';
    require_once CONNECTION_SETTINGS_PATH . 'Cache/YourProviderName.php';
    require_once CONNECTION_SETTINGS_PATH . 'Directory/YourProviderName.php';
    require_once CONNECTION_SETTINGS_PATH . 'Email/YourProviderName.php';
    require_once CONNECTION_SETTINGS_PATH . 'Tools/YourProviderName.php';
}

# This variable determines whether the MediaWiki namespace is used to modify language files
$wgUseDatabaseMessages = true; 

?>