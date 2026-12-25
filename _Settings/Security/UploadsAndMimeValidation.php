<?php

############################################################
# SECURITY: UPLOADS & MIME VALIDATION
############################################################

# when set to true, users will be allowed to upload images and other enabled files. 
## To enable image uploads, make sure the 'images' directory
## is writable, then set this to true:
$wgEnableUploads = true;

# If true, all uploaded files will have their file extension checked, depending on various configuration settings (see below), to determine whether the upload will be allowed. 
$wgCheckFileExtensions = true;

# Determines if the MIME type of uploaded files should be checked. 
$wgVerifyMimeType = true;

# If set to true, users will only be able to upload files with specifically permitted extensions
$wgStrictFileExtensions = true;

# Whitelist of allowed file types
$wgFileExtensions = [
    'png', 'jpg', 'jpeg', 'gif', 'ttf', 'otf', 'woff', 'woff2'
];

# Whether to disable the upload system's checks for HTML/JavaScript. 
$wgDisableUploadScriptChecks = false;

# This is a temporary feature flag which may be removed when chunked uploads are considered stable. See Phab:T74768.
$wgEnableChunkedUploads = false;

?>