
<?php
// date_default_timezone_set('America/New_York'); // Replace with your desired timezone
//Zona Horaria (Si lis datos grabar con una hora adelantada o atrazada cambiar este dato)
date_default_timezone_set("America/Monterrey");
 //Zona Horaria (Si lis datos grabar con una hora adelantada o atrazada cambiar este dato)
// ("America/Monterrey");
//Europe/Berlin

include_once('libs/composer/vendor/autoload.php'); 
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

require_once(LIB_PATH_INC.'data_c.php'); //Pendiente de Actualizar
require_once(LIB_PATH_INC.'config.php');
require_once(LIB_PATH_INC.'functions.php');
require_once(LIB_PATH_INC.'session.php');
require_once(LIB_PATH_INC.'upload.php');
require_once(LIB_PATH_INC.'database.php');
require_once(LIB_PATH_INC.'bridge.php');
require_once(LIB_PATH_INC.'x-block.php');
require_once(LIB_PATH_INC.'paginator.php');
require_once(LIB_PATH_INC.'0-prueba.php');
require_once(LIB_PATH_INC.'0-Fix.php');
require_once(LIB_PATH_INC.'0-General.php');
require_once(LIB_PATH_INC.'0-Report.php');
require_once(LIB_PATH_INC.'1-SA.php');
require_once(LIB_PATH_INC.'5-Equip.php');
require_once(LIB_PATH_INC.'6-Digi.php');
require_once(LIB_PATH_INC.'10-Alma.php');
require_once(LIB_PATH_INC.'11-Brig.php');
require_once(LIB_PATH_INC.'32-mod-10.php');
require_once(LIB_PATH_INC.'¤-judgment.php');
require_once(LIB_PATH_INC.'♤-Brig.php');


require_once(LIB_PATH_INC.'sql.php');
require_once(LIB_PATH_INC.'g-connect.php');
//require_once(LIB_PATH_INC.'upload-doc.php');//

require_once(LIB_PATH_INC.'Δ-unknown.php');
require_once(LIB_PATH_INC.'Θ-unknown.php');
require_once(LIB_PATH_INC.'Θ-upload.php');
require_once(LIB_PATH_INC.'Ψ-unknown.php');
require_once(LIB_PATH_INC.'Ψ-upload.php');
require_once(LIB_PATH_INC.'Γ-unknown.php');
require_once(LIB_PATH_INC.'Γ-upload-doc.php');
require_once(LIB_PATH_INC.'Π-unknown.php');
require_once(LIB_PATH_INC.'Π-upload-doc.php');
require_once(LIB_PATH_INC.'Ξ-unknown.php');
require_once(LIB_PATH_INC.'Ξ-upload-mod.php');
require_once(LIB_PATH_INC.'Δ-upload-doc.php');
require_once(LIB_PATH_INC.'Ω-unknown.php');


//require_once(LIB_PATH_INC.'Ω-upload.php');
require_once(LIB_PATH_INC.'Λ-unknown.php');
require_once(LIB_PATH_INC.'Λ-upload.php');
require_once(LIB_PATH_INC.'Σ-unknown.php');
require_once(LIB_PATH_INC.'Σ-upload-doc.php');
include_once('libs/php/b_ip_data_validate.php');
include_once('libs/php/count_v_err_validate.php');
include_once('libs/php/count_v_err_user_validate.php');
include_once('libs/php/count_v_idle_validate.php');
include_once('libs/php/count_v_idle_ip_validate.php');
require_once(LIB_PATH_INC.'ø-unknown.php');
?>
