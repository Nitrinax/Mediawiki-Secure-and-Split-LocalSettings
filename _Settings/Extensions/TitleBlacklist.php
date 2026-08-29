<?php

# settings for https://www.mediawiki.org/wiki/Extension:TitleBlacklist

# Array of title blacklist sources. Should be in array( name => source description ) format. 
$wgTitleBlacklistSources = [
    [
        'type' => 'localpage',
        'src'  => 'MediaWiki:Titleblacklist'
    ],
];

# blocks account created automatically that match the blacklists. 
$wgTitleBlacklistBlockAutoAccountCreation = true;

# 
$wgTitleBlacklistCaching = [
	"warningchance" => 100,
	"expiry" => 900,
	"warningexpiry" => 600
];

?>