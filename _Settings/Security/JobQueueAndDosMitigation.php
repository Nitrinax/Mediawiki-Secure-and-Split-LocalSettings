<?php

############################################################
# SECURITY: JOBQUEUE / DoS MITIGATION
############################################################

# Do not execute jobs during requests - prevents flood DoS
$wgJobRunRate = 0;

?>