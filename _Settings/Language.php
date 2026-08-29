<?php

# Site language code, should be one of the list in ./includes/Languages/Data/Names.php
$wgLanguageCode = "en";

# will override the default user preferences for anonymous visitors and users who have not customized their preferences
$wgDefaultUserOptions['language'] = 'en';

# Whether to enable language variant conversion. Currently only zh supports this function, to convert between Traditional and Simplified Chinese.
# This flag is meant to isolate the (untested) conversion code, so that if it breaks, only zh will be affected. 
// $wgDisableLangConversion = false;

# Whether to enable language variant conversion for links. 
// $wgDisableTitleConversion = false;

# Default variant code, if false, the default will be the language code. Only works when it is defined as a variant in the LanguageConverter class of that language. 
// $wgDefaultLanguageVariant = "";

# Disabled variants for language variant conversion. 
// $wgDisabledVariants = [];

# List of language names or overrides for default names
// $wgExtraLanguageNames = [];

# This array makes the codes not appear as a selectable language on the installer, and excludes them when running the transstat.php script. 
// $wgExtraLanguageCodes = [];

# This global variable contains an array of language codes that don't have a corresponding set of translated system messages and never will. 
// $wgDummyLanguageCodes = [];

# Localisation cache configuration. Associative array with keys: 
// $wgLocalisationCacheConf = [
// 	'class' => LocalisationCache::class,
// 	'store' => 'detect',
// 	'storeClass' => false,
// 	'storeDirectory' => false,
// 	'storeServer' => [],
// 	'forceRecache' => false,
// 	'manualRecache' => false,
// ];

?>