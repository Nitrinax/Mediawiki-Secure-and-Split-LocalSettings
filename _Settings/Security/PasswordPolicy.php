<?php

############################################################
# SECURITY: PASSWORD POLICY
############################################################

# General setup of policy checks
$wgPasswordPolicy['policies']['default']['MinimalPasswordLength'] = [
    'value' => 12,
    'suggestChangeOnLogin' => true,
];

$wgPasswordPolicy['policies']['default']['PasswordCannotBeSubstringInUsername'] = [
    'value' => true,
    'suggestChangeOnLogin' => true,
];

$wgPasswordPolicy['policies']['default']['PasswordCannotMatchDefaults'] = [
    'value' => true,
    'suggestChangeOnLogin' => true,
];

$wgPasswordPolicy['policies']['default']['PasswordNotInCommonList'] = [
    'value' => true,
    'suggestChangeOnLogin' => true,
];


?>