<?php

# Database host name or IP address. 
$wgDBserver = "localhost";

# Name of the database used by current installation of MediaWiki. 
$wgDBname = "Your wiki db name";

# Database username
$wgDBuser = "Your wiki db user";

# The password for $wgDBuser
$wgDBpassword = "Your wiki db user passwd";

# Type of database. 
$wgDBtype = "mysql";

# Table name prefix. This should be alphanumeric, contain neither spaces nor hyphens, and end in "_".
$wgDBprefix = "";

# Whether to use SSL in DB connection. 
$wgDBssl = true;

# Whether to use compression in DB connection. 
$wgDBcompress = true;

# MySQL table options to use during installation or update. 
$wgDBTableOptions = "ENGINE=InnoDB, DEFAULT CHARSET=binary";

# Shared database table
# This has no effect unless $wgSharedDB is also set.
$wgSharedTables[] = "actor";

?>