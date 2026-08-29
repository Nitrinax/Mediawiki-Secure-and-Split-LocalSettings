<?php

############################################################
# SECURITY: RATE LIMITS (EDIT / MOVE / API / MAILUSER / USER / NEWBIE / ANON)
############################################################

# This setting provides a simple rate limiter to brake floods of edits and other potentially destructive behavior, like sending out emails to other users. 
$wgRateLimits = [

    # ------------------------------------------------------
    # EDIT LIMITS - Protect against edit flooding & vandalism
    # ------------------------------------------------------
    'edit' => [
        'user'    => [4, 60],    # confirmed users: 4 edits per minute
        'newbie'  => [2, 60],    # new accounts: 2 edits per minute
        'ip'      => [8, 60],    # per IP: 8 edits per minute
        'subnet' => [20, 60],    # Protects against botnets that use many IPs from a range.
    ],

    # ------------------------------------------------------
    # MOVE LIMITS - Prevent page move vandalism
    # ------------------------------------------------------
    'move' => [
        'user'    => [2, 60],    # confirmed users: 2 moves per minute
        'newbie'  => [1, 300],   # new accounts: 1 move every 5 minutes
        'ip'      => [1, 300],   # per IP: 1 move every 5 minutes
        'subnet' => [2, 300],    # Botnet-driven vandalism
    ],

    # ------------------------------------------------------
    # API LIMITS - Mitigate API flooding & bot abuse
    # ------------------------------------------------------
    'api' => [
        'user'    => [200, 60],  # confirmed users: 200 API requests/min
        'newbie'  => [20, 60],   # new accounts: 20 API requests/min
        'ip'      => [100, 60],  # per IP: 100 API requests/min
        'subnet' => [200, 60],   # effective against API flooding
    ],

    # ------------------------------------------------------
    # MAILUSER LIMITS - Prevent email spam via user-to-user mail
    # ------------------------------------------------------
    'mailuser' => [
        'user'    => [2, 3600],  # confirmed users: 2 mails per hour
        'newbie'  => [1, 3600],  # new accounts: 1 mail per hour
        'ip'      => [5, 3600],  # per IP: 5 mails per hour
        'subnet' => [2, 3600],   # Email spam via botnet IP
    ],

    # ------------------------------------------------------
    # USER LIMITS - Generic user action throttling
    # ------------------------------------------------------
    'user' => [
        'user'    => [100, 60],  # confirmed users: 100 actions/min
        'newbie'  => [10, 60],   # new accounts: 10 actions/min
        'ip'      => [50, 60],   # per IP: 50 actions/min
    ],

    # ------------------------------------------------------
    # UPLOAD LIMITS
    # ------------------------------------------------------
    'upload' => [
        'user' => [5, 60],
        'newbie' => [1, 300],
        'ip' => [3, 300],
    ],

];

?>