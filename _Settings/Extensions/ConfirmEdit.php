<?php

# settings for https://www.mediawiki.org/wiki/Extension:ConfirmEdit

$wgCaptchaClass = 'SimpleCaptcha';

# The following conditions can trigger a CAPTCHA to be displayed: 
$wgCaptchaTriggers['edit'] = false;
$wgCaptchaTriggers['create'] = false;
$wgCaptchaTriggers['sendemail'] = true;
$wgCaptchaTriggers['addurl'] = true;
$wgCaptchaTriggers['createaccount'] = true;
$wgCaptchaTriggers['login'] = true;
$wgCaptchaTriggers['badlogin'] = true;
$wgCaptchaTriggers['badloginperuser'] = true;

# The triggers edit, create and addurl can be configured per namespace using the $wgCaptchaTriggersOnNamespace setting.
$wgCaptchaTriggersOnNamespace[NS_TALK]['addurl'] = true;
$wgCaptchaTriggersOnNamespace[NS_PROJECT]['edit'] = true;

# When using the badlogin or badloginperuser triggers, the following configuration variables control how many failed login attempts
# per-IP and per-user are allowed before a CAPTCHA is required, and how long it takes until the CAPTCHA requirement expires: 
$wgCaptchaBadLoginAttempts = 3;
$wgCaptchaBadLoginExpiration = 300; // 300 seconds = 5 minutes
$wgCaptchaBadLoginPerUserAttempts = 20;
$wgCaptchaBadLoginPerUserExpiration = 600; // 600 seconds = 10 minutes

?>