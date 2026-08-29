<?php

############################################################
# DEFAULT USER OPTIONS (WITH DISABLEMAIL)
############################################################

$wgDefaultUserOptions['language'] = 'en';

# Block user-to-user emails completely
$wgDefaultUserOptions['disablemail'] = 1;

# Watchlist & Database-Performance
$wgDefaultUserOptions['watchdefault']   = 0;
$wgDefaultUserOptions['watchcreations'] = 0;
$wgDefaultUserOptions['watchmoves']     = 0;
$wgDefaultUserOptions['watchdeletion'] = 0;
$wgDefaultUserOptions['watchuploads']   = 0;

# SESSION-SEcurity
$wgDefaultUserOptions['rememberpassword'] = 0;

# Data Protection & System Mail Flooding
$wgDefaultUserOptions['enotifrevealaddr']     = 0;
$wgDefaultUserOptions['enotifwatchlistpages'] = 0;
$wgDefaultUserOptions['enotifusertalkpages']  = 0;
$wgDefaultUserOptions['enotifminoredits']     = 0;

?>