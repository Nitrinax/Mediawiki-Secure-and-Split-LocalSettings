<?php

############################################################
# MAINTENANCE SETTINGS
############################################################

# disallows editing, displaying the string given as the reason. The reason provided is preceded by the contents of MediaWiki:Readonlywarning. 
$wgReadOnly = 'The wiki is currently undergoing scheduled maintenance. Please check back soon.';

# To disable file delete/restore temporarily. This does not prevent users from uploading files, which currently must be separately disabled using 
$wgUploadMaintenance = true;

# when set to true, users will be allowed to upload images and other enabled files. 
$wgEnableUploads = false;

# This means that changing the value will immediately detach all sessions and log all users out.
# This is intended for emergencies such as a mass account compromise. 
$wgAuthenticationTokenVersion = "4711";

$wgSecretKey = "oytejrzsjezk457i4k406coi}2506iorxj,ezewjckgjterpj7uvwe56p";

$wgCookiePrefix = 'wiki_maintenance'; 

$wgSpecialPages['Userlogin'] = DisabledSpecialPage::getCallback(
    'Userlogin',
    'This function is temporarily disabled during maintenance.'
);

$wgGroupPermissions['*']['createaccount'] = false;
$wgGroupPermissions['*']['login'] = false; 
$wgGroupPermissions['sysop']['readonlyoverride'] = false;
$wgGroupPermissions['sysop']['viewsourcetext '] = false;
$wgGroupPermissions['sysop']['edit'] = false;
$wgGroupPermissions['sysop']['delete'] = false;
$wgGroupPermissions['sysop']['move'] = false;
$wgGroupPermissions['sysop']['protect'] = false;
$wgGroupPermissions['sysop']['createaccount'] = false;
$wgGroupPermissions['sysop']['move-rootuserpages'] = false;
$wgGroupPermissions['sysop']['upload'] = false;
$wgGroupPermissions['sysop']['purge'] = false;

# Remove login link from user navigation (for all skins)
$wgHooks['SkinTemplateNavigation::Universal'][] = function ( $skin, &$links ) {
    unset( $links['user-menu']['login'] );
    unset( $links['user-menu']['login-private'] );
    unset( $links['user-menu']['preferences'] );
    unset( $links['user-menu']['watchlist'] );
    unset( $links['views']['edit'] );
    unset( $links['views']['submit'] );
    unset( $links['actions']['delete'] );
    unset( $links['actions']['move'] );
    unset( $links['actions']['protect'] );
    unset( $links['actions']['unprotect'] );
    unset( $links['actions']['rollback'] );
    unset( $links['actions']['watch'] );
    unset( $links['actions']['unwatch'] );
    unset( $links['actions']['purge'] );
    unset( $links['user-actions']['create'] );
    unset( $links['user-actions']['edit'] );
    unset( $links['user-actions']['delete'] );
    unset( $links['user-actions']['move'] );
    unset( $links['user-actions']['submit'] );
    unset( $links['user-actions']['protect'] );
    unset( $links['user-actions']['unprotect'] );
    unset( $links['user-actions']['rollback'] );
    unset( $links['user-actions']['purge'] );
    unset( $links['user-actions']['createaccount'] );
    unset( $links['user-actions']['upload'] );
    return true;
};

?>