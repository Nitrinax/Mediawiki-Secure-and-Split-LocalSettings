<?php

# settings for https://www.mediawiki.org/wiki/Extension:ContributionCredits

# Show the credits as a full section with a list, rather than a compact list 
$wgContributionCreditsHeader = false;

# Use the real names, rather than the user names 
$wgContributionCreditsUseRealNames = false;

# List of user names to exclude from the contributors list, for example: 
$wgContributionCreditsUsersExclude = [
	'MediaWiki default',
	'Maintenance Script'
];

# Array of categories whose pages will not show credits, for example: 
$wgContributionCreditsExcludedCategories = [
	'Category:No credits',
	'Category:High visibility pages',
	'Category:Mainpage',
    'Category:Main Page'
];

?>