<?php

# Enabled extensions. Most of the extensions are enabled by adding
# wfLoadExtension( 'ExtensionName' );
# to LocalSettings.php. Check specific extension documentation for more details.
# The following extensions were automatically enabled:

# https://www.mediawiki.org/wiki/Extension:AbuseFilter
wfLoadExtension( 'AbuseFilter' );

# https://www.mediawiki.org/wiki/Extension:Cite
wfLoadExtension( 'Cite' );

# https://www.mediawiki.org/wiki/Extension:ConfirmEdit
wfLoadExtension( 'ConfirmEdit' );

# https://www.mediawiki.org/wiki/Extension:ImageMap
wfLoadExtension( 'ImageMap' );

# https://www.mediawiki.org/wiki/Extension:InputBox
wfLoadExtension( 'InputBox' );

# https://www.mediawiki.org/wiki/Extension:Lockdown
wfLoadExtension( 'Lockdown' );

# https://www.mediawiki.org/wiki/Extension:NtrnxXmlNodeRemover
wfLoadExtension( 'NtrnxXmlNodeRemover' );

# https://www.mediawiki.org/wiki/Extension:ParserFunctions
wfLoadExtension( 'ParserFunctions' );

# https://www.mediawiki.org/wiki/Extension:SpamBlacklist
wfLoadExtension( 'SpamBlacklist' );

#https://www.mediawiki.org/wiki/Extension:TitleBlacklist
wfLoadExtension( 'TitleBlacklist' );

# https://www.mediawiki.org/wiki/Extension:AntiSpoof
wfLoadExtension( 'AntiSpoof' );

# https://www.mediawiki.org/wiki/Extension:ContributionCredits
wfLoadExtension( 'ContributionCredits' );

# https://www.mediawiki.org/wiki/Extension:UniversalLanguageSelector
wfLoadExtension( 'UniversalLanguageSelector' );

# https://www.mediawiki.org/wiki/Extension:UserFunctions
wfLoadExtension( 'UserFunctions' );

# https://www.mediawiki.org/wiki/Extension:Translate
wfLoadExtension( 'Translate' );

# must be loaded as the last extension
# https://www.mediawiki.org/wiki/Extension:Moderation
wfLoadExtension( 'Moderation' );

define('EXTENSIONS_SETTINGS_PATH', __DIR__ . '/Extensions/');

require_once EXTENSIONS_SETTINGS_PATH . 'AbuseFilter.php';
require_once EXTENSIONS_SETTINGS_PATH . 'AntiSpoof.php';
require_once EXTENSIONS_SETTINGS_PATH . 'Cite.php';
require_once EXTENSIONS_SETTINGS_PATH . 'ConfirmEdit.php';
require_once EXTENSIONS_SETTINGS_PATH . 'ContributionCredits.php';
require_once EXTENSIONS_SETTINGS_PATH . 'ImageMap.php';
require_once EXTENSIONS_SETTINGS_PATH . 'InputBox.php';
require_once EXTENSIONS_SETTINGS_PATH . 'Lockdown.php';
require_once EXTENSIONS_SETTINGS_PATH . 'NtrnxXmlNodeRemover.php';
require_once EXTENSIONS_SETTINGS_PATH . 'ParserFunctions.php';
require_once EXTENSIONS_SETTINGS_PATH . 'SpamBlacklist.php';
require_once EXTENSIONS_SETTINGS_PATH . 'TitleBlacklist.php';
require_once EXTENSIONS_SETTINGS_PATH . 'Translate.php';
require_once EXTENSIONS_SETTINGS_PATH . 'UniversalLanguageSelector.php';
require_once EXTENSIONS_SETTINGS_PATH . 'UserFunctions.php';
require_once EXTENSIONS_SETTINGS_PATH . 'Moderation.php';

?>