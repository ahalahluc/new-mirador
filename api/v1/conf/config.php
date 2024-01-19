<?php
define('ROOT', '/var/www/mirador/');
//define('ROOT', 'E:/Software/apache/htdocs/mirador/');
//define('APIBASE', 'http://localhost/mirador/api/v1/');
define('APIBASE', 'https://dev-api.miradorhealth.com/v1/');
define('ADMIN_ROOT', ROOT.'admin/');
define('VERSION_ROOT', ROOT.'api/v1/');
define('CONTROLLER_DIR', VERSION_ROOT.'controllers/');
define('DATABASE_DIR', ROOT.'database/');
define('SERVICE_DIR', DATABASE_DIR.'services/');
define('MODEL_DIR', DATABASE_DIR.'models/');
define('CONFIG_DIR', VERSION_ROOT.'conf/');
define('UTIL_DIR', VERSION_ROOT.'util/');
define('FILES', 'files/');
define('FIRMWARE', 'firmwares/');
define('ADMIN_FILES', ADMIN_ROOT.FILES);
define('OTA_FIRMWARE_DOWNLOAD_LOCATION', ADMIN_FILES.FIRMWARE);

define('BATTERY_LEVEL1', '5.300'); //V
define('BATTERY_LEVEL2', '5.000'); //V
define('BATTERY_LEVEL_HYSTERESIS_THRESHOLD', '0.100'); //V
define('BATTERY_LEVEL_CLAMP_LOW', '-0.300'); //V
define('BATTERY_LEVEL_CLAMP_HIGH', '0.300'); //V
define('BATTERY_LEVEL_SCALE_FACTOR', '0.97');
define('BATTERY_LEVEL_ZERO_OFFSET', '0.03');
define('MAX_LIQUID_LEVEL', '3000');
define('LIQUID_LEVEL1', '750');
define('LIQUID_LEVEL2', '300');
define('FROM_EMAIL_ADDERSS', 'DoNotReply@miradorhealth.com');
define('EMAIL_MESSAGE_TYPE', 'text/html');
define('EMAIL_FROM_NAME', 'Mirador Health');

require_once (CONTROLLER_DIR.'BaseController.php');
require_once (CONFIG_DIR.'messages.php');
require_once (SERVICE_DIR.'BaseService.php');
require_once (SERVICE_DIR.'AuthenticationService.php');

define('LOG', VERSION_ROOT.'logs/');

date_default_timezone_set('UTC');
?>
