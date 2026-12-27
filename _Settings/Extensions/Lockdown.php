<?php

# settings for https://www.mediawiki.org/wiki/Extension:Lockdown

$wgGroupPermissions['author']['read'] = true;
$wgGroupPermissions['author']['edit'] = true;
# translator and translateadmin are created by Extension:Translate

# Define custom namespace constants (value freely selectable starting at 3000 upto 4999)
define("NS_AUTHOR", 4000);
define("NS_AUTHOR_TALK", 4001);
define("NS_TRANSLATOR", 4100);
define("NS_TRANSLATOR_TALK", 4101);
define("NS_TRANSLATEADMIN", 4200);
define("NS_TRANSLATEADMIN_TALK", 4201);
define("NS_ADMIN", 4900);
define("NS_ADMIN_TALK", 4901);

# Define namespace names
$wgExtraNamespaces[NS_AUTHOR] = "Author";
$wgExtraNamespaces[NS_AUTHOR_TALK] = "Author_Discussion";
$wgExtraNamespaces[NS_TRANSLATOR] = "Translator";
$wgExtraNamespaces[NS_TRANSLATOR_TALK] = "Translator_Discussion";
$wgExtraNamespaces[NS_TRANSLATEADMIN] = "Translateadmin";
$wgExtraNamespaces[NS_TRANSLATEADMIN_TALK] = "Translateadmin_Discussion";
$wgExtraNamespaces[NS_ADMIN] = "Admin";
$wgExtraNamespaces[NS_ADMIN_TALK] = "Admin_Discussion";

# In this example, ONLY members of the "sysop" and "user" groups are allowed access
$wgNamespacePermissionLockdown[NS_AUTHOR]['read'] = [ 'author', 'sysop' ];
$wgNamespacePermissionLockdown[NS_AUTHOR_TALK]['read'] = [ 'author', 'sysop' ];
$wgNamespacePermissionLockdown[NS_TRANSLATOR]['read'] = [ 'translator', 'sysop' ];
$wgNamespacePermissionLockdown[NS_TRANSLATOR_TALK]['read'] = [ 'translator', 'sysop' ];
$wgNamespacePermissionLockdown[NS_TRANSLATEADMIN]['read'] = [ 'translationadmin', 'sysop' ];
$wgNamespacePermissionLockdown[NS_TRANSLATEADMIN_TALK]['read'] = [ 'translationadmin', 'sysop' ];
$wgNamespacePermissionLockdown[NS_ADMIN]['read'] = [ 'sysop' ];
$wgNamespacePermissionLockdown[NS_ADMIN_TALK]['read'] = [ 'sysop' ];

# Optional: Also block editing for everyone else
$wgNamespacePermissionLockdown[NS_AUTHOR]['edit'] = [ 'sysop', 'author' ];
$wgNamespacePermissionLockdown[NS_AUTHOR_TALK]['edit'] = [ 'sysop', 'author' ];
$wgNamespacePermissionLockdown[NS_TRANSLATOR]['edit'] = [ 'translator', 'sysop' ];
$wgNamespacePermissionLockdown[NS_TRANSLATOR_TALK]['edit'] = [ 'translator', 'sysop' ];
$wgNamespacePermissionLockdown[NS_TRANSLATEADMIN]['edit'] = [ 'translationadmin', 'sysop' ];
$wgNamespacePermissionLockdown[NS_TRANSLATEADMIN_TALK]['edit'] = [ 'translationadmin', 'sysop' ];
$wgNamespacePermissionLockdown[NS_ADMIN]['edit'] = [ 'sysop' ];
$wgNamespacePermissionLockdown[NS_ADMIN_TALK]['edit'] = [ 'sysop' ];

# prevents pages from these namespaces from being transcluded as templates
$wgNonincludableNamespaces[] = NS_AUTHOR;
$wgNonincludableNamespaces[] = NS_AUTHOR_TALK;
$wgNonincludableNamespaces[] = NS_TRANSLATOR;
$wgNonincludableNamespaces[] = NS_TRANSLATOR_TALK;
$wgNonincludableNamespaces[] = NS_TRANSLATEADMIN;
$wgNonincludableNamespaces[] = NS_TRANSLATEADMIN_TALK;
$wgNonincludableNamespaces[] = NS_ADMIN;
$wgNonincludableNamespaces[] = NS_ADMIN_TALK;

# Prevents users who are not logged 
$wgNamespacePermissionLockdown[NS_TEMPLATE]['read'] = ['user'];
$wgNamespacePermissionLockdown[NS_CATEGORY]['read'] = ['user'];
$wgNamespacePermissionLockdown[NS_MEDIAWIKI]['read'] = ['user'];

# Special pages that must be accessible to everyone (including anonymous users)
$wgSpecialPageLockdown['Userlogin'] = [ '*'];
# $wgSpecialPageLockdown['Confirmemail'] = [ '*', 'user' ];

# ---- Special pages that should be visible to logged-in users (alias coverage) ----
# (The catch-all rule alone is insufficient here, as aliases are not automatically captured)

$wgSpecialPageLockdown['Allpages'] = [ 'user' ];
$wgSpecialPageLockdown['BlockList'] = [ 'user' ];
$wgSpecialPageLockdown['Categories'] = [ 'user' ];
$wgSpecialPageLockdown['Contributions'] = [ 'user' ];
$wgSpecialPageLockdown['EditWatchlist/clear'] = [ 'user' ];
$wgSpecialPageLockdown['Export'] = [ 'user' ];
$wgSpecialPageLockdown['Linksearch'] = [ 'user' ];
$wgSpecialPageLockdown['Listadmins'] = [ 'user' ];
$wgSpecialPageLockdown['Listbots'] = [ 'user' ];
$wgSpecialPageLockdown['Listfiles'] = [ 'user' ];
$wgSpecialPageLockdown['Listgrouprights'] = [ 'user' ];
$wgSpecialPageLockdown['Listusers'] = [ 'user' ];
$wgSpecialPageLockdown['Log'] = [ 'user' ];
$wgSpecialPageLockdown['Newpages'] = [ 'user' ];
$wgSpecialPageLockdown['Preferences'] = [ 'user' ];
$wgSpecialPageLockdown['Randompage'] = [ 'user' ];
$wgSpecialPageLockdown['Recentchanges'] = [ 'user' ];
$wgSpecialPageLockdown['Specialpages'] = [ 'user' ];
$wgSpecialPageLockdown['Statistics'] = [ 'user' ];
$wgSpecialPageLockdown['Upload'] = [ 'user' ];
$wgSpecialPageLockdown['Version'] = [ 'user' ];
$wgSpecialPageLockdown['WatchList'] = [ 'user' ];
$wgSpecialPageLockdown['Whatlinkshere'] = [ 'user' ];

# Special pages accessible ONLY to admins
$wgSpecialPageLockdown['CreateAccount'] = [ 'sysop' ];

# all other special pages for users only
$wgSpecialPageLockdown[] = [ 'user' ];

?>