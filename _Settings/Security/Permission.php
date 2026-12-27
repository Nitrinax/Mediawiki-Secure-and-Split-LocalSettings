<?php

############################################################
# SECURITY: PERMISSIONS
############################################################

# group all (*)
$wgGroupPermissions['*']['read'] = true;

$wgGroupPermissions['*']['abusefilter-log'] = false;
$wgGroupPermissions['*']['abusefilter-log-detail'] = false;
$wgGroupPermissions['*']['abusefilter-view'] = false;
$wgGroupPermissions['*']['createpage'] = false;
$wgGroupPermissions['*']['createtalk'] = false;
$wgGroupPermissions['*']['createaccount'] = false;
$wgGroupPermissions['*']['autocreateaccount'] = false;
$wgGroupPermissions['*']['edit'] = false;
$wgGroupPermissions['*']['lookupuser'] = false;
$wgGroupPermissions['*']['upload'] = false;
$wgGroupPermissions['*']['purge'] = false;

# group user
$wgGroupPermissions['user']['abusefilter-log'] = true;
$wgGroupPermissions['user']['abusefilter-log-detail'] = true;
$wgGroupPermissions['user']['abusefilter-view'] = true;
$wgGroupPermissions['user']['abusefilter-modify'] = false;
$wgGroupPermissions['user']['abusefilter-privatedetails'] = false;
$wgGroupPermissions['user']['abusefilter-modify-restricted'] = false;
$wgGroupPermissions['user']['abusefilter-revert'] = false;
$wgGroupPermissions['user']['abusefilter-access-protected-vars'] = false;
$wgGroupPermissions['user']['abusefilter-protected-vars-log'] = false;
$wgGroupPermissions['user']['createaccount'] = false;
$wgGroupPermissions['user']['createpage'] = true;
$wgGroupPermissions['user']['createtalk'] = true;
$wgGroupPermissions['user']['move-rootuserpages'] = false;
$wgGroupPermissions['user']['edit'] = true;
$wgGroupPermissions['user']['interwiki'] = false;
$wgGroupPermissions['user']['upload'] = true;
$wgGroupPermissions['user']['purge'] = false;
$wgGroupPermissions['user']['translate-messagereview'] = false;

# group translator
$wgGroupPermissions['translator']['translate'] = true;
$wgGroupPermissions['translator']['translate-messagereview'] = true;

# grouptranslationadmin
$wgGroupPermissions['translationadmin']['translate-manage'] = true;
$wgGroupPermissions['translationadmin']['pagetranslation'] = true;
$wgGroupPermissions['translationadmin']['translate-messagereview'] = true;
$wgGroupPermissions['translationadmin']['translate-import'] = true;
$wgGroupPermissions['translationadmin']['translate-sandboxmanage'] = true;
$wgGroupPermissions['translationadmin']['translate-publish'] = true;	

# Bots allowed to read, but not write or purge
$wgGroupPermissions['bot']['read'] = true;
$wgGroupPermissions['bot']['edit'] = false;
$wgGroupPermissions['bot']['purge'] = false;
$wgGroupPermissions['bot']['apihighlimits'] = true;

# group sysop
$wgGroupPermissions['sysop']['createaccount'] = true;
$wgGroupPermissions['sysop']['move-rootuserpages'] = true;
$wgGroupPermissions['sysop']['upload'] = true;
$wgGroupPermissions['sysop']['purge'] = true;
$wgGroupPermissions['sysop']['translate-messagereview'] = true;

# for Extension:ConfirmEdit
$wgGroupPermissions['*']['skipcaptcha'] = false;
$wgGroupPermissions['user']['skipcaptcha'] = false;
$wgGroupPermissions['autoconfirmed']['skipcaptcha'] = false;
$wgGroupPermissions['emailconfirmed']['skipcaptcha'] = true;
$wgGroupPermissions['translator']['skipcaptcha'] = true; # T36182: needed with ConfirmEdit
$wgGroupPermissions['translationadmin']['skipcaptcha'] = true; # T36182: needed with ConfirmEdit
$wgGroupPermissions['bot']['skipcaptcha'] = true;
$wgGroupPermissions['sysop']['skipcaptcha'] = true;

# for Extension:AbuseFilter
$wgGroupPermissions['sysop']['abusefilter-access-protected-vars'] = true;
$wgGroupPermissions['sysop']['abusefilter-log-private'] = true;
$wgGroupPermissions['sysop']['abusefilter-modify'] = true;
$wgGroupPermissions['sysop']['abusefilter-modify-restricted'] = true;
$wgGroupPermissions['sysop']['abusefilter-privatedetails'] = true;
$wgGroupPermissions['sysop']['abusefilter-protected-vars-log'] = true;
$wgGroupPermissions['sysop']['abusefilter-revert'] = true;
$wgGroupPermissions['sysop']['abusefilter-view-private'] = true;

# for Extension:Translate
$wgGroupPermissions['sysop']['pagetranslation'] = true;

# grants administrators (sysop) the user right to change the language of individual wiki pages.
$wgGroupPermissions['sysop']['pagelang'] = true;

# grants the administrator (sysop) group permission to use the translation tools provided by the Translate Extension in MediaWiki
$wgGroupPermissions['sysop']['translate'] = true;

# grants the administrator (sysop) to manages message groups and translation parameters
$wgGroupPermissions['sysop']['translate-manage'] = true;

# grants the administrator (sysop) to reviews and marks translations as verified
$wgGroupPermissions['sysop']['translate-messagereview'] = true;

# grants the administrator (sysop) to add and remove users to and from this group
$wgAddGroups['sysop'][] = 'translator'; 
$wgRemoveGroups['sysop'][] = 'translator';

# grants the administrator (sysop) to add and remove users to and from this group
$wgAddGroups['sysop'][] = 'translationadmin';
$wgRemoveGroups['sysop'][] = 'translationadmin';

# for Extension:Moderation
# Please restrict the renaming of pages to a trusted group (not just automoderated), because it can be used for difficult-to-revert vandalism.
$wgGroupPermissions['automoderated']['skip-move-moderation'] = false;
$wgGroupPermissions['sysop']['skip-move-moderation'] = true;
# Registering new accounts with offensive names is still a way for a vandal to show itself in the RecentChanges. A simple solution is to remove newusers log from RecentChanges: 
$wgLogRestrictions["newusers"] = 'moderation';

?>