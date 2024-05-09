<?php
define('ROOT', '/var/www/mirador/');
//define('ROOT', 'E:/Software/apache/htdocs/mirador/');
define('ADMIN', ROOT.'admin/');
define('CONF', ADMIN.'conf/');
define('CLASSES', ADMIN.'classes/');
define('ADMIN_UTIL', CLASSES.'util/');
define('CONTROLLER', ADMIN.'controller/');
define('VIEW', ADMIN.'view/');
define('IMAGES', ADMIN.'images/');
define('FILES', ADMIN.'files/');
define('PROFILE_IMAGES', FILES.'profile_images/');
define('FIRMWARES', FILES.'firmwares/');
define('ORGANIZATION_IMAGES', FILES.'organization_images/');
define('HELPER', ADMIN.'helper/');

define('DB', ROOT.'database/');
define('MODEL', DB.'models/');
define('SERVICE', DB.'services/');
define('UTIL', DB.'util/');

//define('BASE', 'http://www.bootstrap.co.in/mirador/');
define('BASE', 'http://localhost/mirador/');
define('BASE_ADMIN', BASE.'admin/');
define('CSS', BASE_ADMIN.'css/');
define('JS', BASE_ADMIN.'js/');
define('IMAGEURL', BASE_ADMIN.'images/');
define('FILES_URL', BASE_ADMIN.'files/');
define('API_LOGS', FILES_URL.'api_logs/');
define('FIRMWARES_URL', FILES_URL.'firmwares/');
define('ORGANIZATION_IMAGES_URL', FILES_URL.'organization_images/');
define('PROFILE_IMAGES_URL', FILES_URL.'profile_images/');
define('REPORTS', FILES_URL.'reports/');
define('SAMPLE_FILES_URL', FILES_URL.'sample_files/');
define('API', BASE.'api/v1/');
//define('API', 'https://dev-api.miradorhealth.com/v1/');
define('LOG', ADMIN.'logs/');

//Basic view elements
define('SAVE', 'Save');
define('LABEL', 'label');
define('NONE', 'none');
define('TEXTFIELD', 'text');
define('PASSWORD', 'password');
define('TEXTAREA', 'textarea');
define('CHECKBOX', 'checkbox');
define('OPTIONS', 'options');
define('RADIOBUTTON', 'radiobutton');
define('DATE', 'date');
define('CURRENCY', 'currency');
define('NUMBER', 'number');
define('FILE', 'file');
define('IMAGE', 'image');
define('MULTIPLE', 'multiple');
define('PREFILLED', 'prefilled');
define('REQUIRED', 'YES');

//Top UI Filter elements
define('DATEFILTER', 'dateFilter');
define('TEXTFILTER', 'textFilter');
define('LISTFILTER', 'listFilter');

define('BATTERY_LEVEL1', '5.300');
define('BATTERY_LEVEL2', '5.000');
define('MAX_LIQUID_LEVEL', '3000');
define('LIQUID_LEVEL1', '750');
define('LIQUID_LEVEL2', '300');
define('FROM_EMAIL_ADDERSS', 'DoNotReply@miradorhealth.com');
define('EMAIL_MESSAGE_TYPE', 'text/html');
define('EMAIL_FROM_NAME', 'Mirador Health');

date_default_timezone_set('UTC');
require_once (BASE_ADMIN.'conf/version.php');
?>
