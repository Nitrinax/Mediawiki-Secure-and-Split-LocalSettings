<?php

# settings for https://www.mediawiki.org/wiki/Extension:AntiSpoof


# This setting determines whether the creation of spoofed (confusable)
# usernames is blocked. If set to 'false', suspicious
# attempts are merely logged but not blocked.
$wgAntiSpoofAccounts = true;

# This list contains characters that are to be prohibited in usernames.
# The default list includes various slashes and similar characters
# that could cause confusion.
$wgAntiSpoofProhibitedCharacters = [
    "̷", "̸", "⁄", "∕", "⎮", "⧶", "⧸", "⫻", "⫽", "／"
];

?>