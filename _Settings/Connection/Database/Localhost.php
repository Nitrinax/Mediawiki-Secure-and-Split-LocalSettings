<?php

# MySQL table options to use during installation or update. 
$wgDBTableOptions = "ENGINE=InnoDB, DEFAULT CHARSET=binary";

# Name of the database used by current installation of MediaWiki. 
$wgDBname = "Your wiki db name";

# Type of database. 
$wgDBtype = "mysql";

# Table name prefix. This should be alphanumeric, contain neither spaces nor hyphens, and end in "_".
$wgDBprefix = "";

$wgDBssl = false;

$wgDBservers = [
    [
        //'host' => "127.0.0.1",
        'host' => "localhost",
        'dbname' => $wgDBname,
        'user' => "Your wiki db user",
        'password' => "Your wiki db user passwd",
        'type' => "mysql",

        'ssl' => true,

        // addition ssl certs if needed
        //'sslCAFile' => dirname(__DIR__, 6) . '/conf/certs/client-key.pem',
        //'sslCertPath' => dirname(__DIR__, 6) . '/conf/certs/client-cert.pem',
        //'sslCAFile' => dirname(__DIR__, 6) . '/conf/certs/ca.pem',
        //'sslCAPath' => dirname(__DIR__, 6) . '/conf/certs',
        
        'driverFlags' => [
            MYSQLI_OPT_SSL_VERIFY_SERVER_CERT => false
        ],

        'flags' => DBO_DEFAULT | MYSQLI_CLIENT_SSL,
        'load' => 1,
    ],
];

# Shared database table
# This has no effect unless $wgSharedDB is also set.
$wgSharedTables[] = "actor";

?>