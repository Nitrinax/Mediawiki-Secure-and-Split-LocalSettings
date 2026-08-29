<?php

# The base URL for uploaded images if shared upload directory isn't to be used
#$wgUploadBaseUrl = "";

# The URL paths to the logo.  Make sure you change this from the default,
# or else you'll overwrite your logo when you upgrade!
# see https://www.mediawiki.org/wiki/Manual:$wgLogos
$wgLogos = [
    '1x' => "$wgResourceBasePath/resources/images/change-your-logo-1x.svg",
    'icon' => "$wgResourceBasePath/resources/assets/change-your-logo.svg",
];

# URLs for HD versions of the site logo
// $wgLogoHD = [
// 	"1.5x" => "path/to/1.5x_version.png",
// 	"2x" => "path/to/2x_version.png"
// ];

# The URL of the site favicon.
$wgFavicon = "$wgResourceBasePath/resources/images/change-your-favicon.png";

# InstantCommons allows wiki to use images from https://commons.wikimedia.org
$wgUseInstantCommons = false;

# Override for copyright metadata. It's set at install time by the installer, either from its own predefined list or from the data returned from the Creative Commons license chooser. Generally it will be of the form: 
$wgRightsIcon = "$wgResourceBasePath/resources/assets/licenses/cc-by-nc-sa.png";

?>