<?php
if ( file_exists ( '/srv/config/private/civicrm/AdNetworkCredentials.php' ) ) {
  define('AD_NETWORK_CREDENTIALS', require '/srv/config/private/civicrm/AdNetworkCredentials.php');
}
