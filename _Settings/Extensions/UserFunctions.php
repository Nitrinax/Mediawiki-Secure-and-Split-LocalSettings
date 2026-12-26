<?php

# settings for https://www.mediawiki.org/wiki/Extension:UserFunctions

# If you want to use any of the following functions: #realname, #username, #useremail, #nickname or #ip, add the following just after that line: 
$wgUFEnabledPersonalDataFunctions = [ 'ip' ];

# Enable user functions additionally in namespace "Main"
$wgUFAllowedNamespaces = [
    NS_MEDIAWIKI => true,
    NS_MAIN => true,
];

?>