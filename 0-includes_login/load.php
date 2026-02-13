
<?php
include_once('0-libs_login/composer/vendor/autoload.php');
// -----------------------------------------------------------------------
// DEFINE SEPERATOR ALIASES
// -----------------------------------------------------------------------
define("URL_SEPARATOR", '/');

define("DS", DIRECTORY_SEPARATOR);

// -----------------------------------------------------------------------
// DEFINE ROOT PATHS
// -----------------------------------------------------------------------
defined('SITE_ROOT')? null: define('SITE_ROOT', realpath(dirname(__FILE__)));
define("LIB_PATH_INC", SITE_ROOT.DS);
require_once(LIB_PATH_INC.'data_c.php');
require_once(LIB_PATH_INC.'config.php');
require_once(LIB_PATH_INC.'functions.php');
require_once(LIB_PATH_INC.'session.php');
require_once(LIB_PATH_INC.'reserve.php');
require_once(LIB_PATH_INC.'data.php');
include_once('0-libs_login/php/b_ip_data_validate.php');
include_once('0-libs_login/php/count_v_err_validate.php');
include_once('0-libs_login/php/count_v_err_user_validate.php');
include_once('0-libs_login/php/count_v_idle_validate.php');
include_once('0-libs_login/php/count_v_idle_ip_validate.php');
?>
