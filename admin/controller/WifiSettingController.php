<?php
require_once (DB_MODEL.'WifiSetting.php');
require_once (DB_MODEL.'Organization.php');
require_once (DB_MODEL.'User.php');

class WifiSettingController extends BaseController {

    protected static $AUTHENTICATION_MODE = array('WPA/WPA2-PSK'=>'WPA/WPA2-PSK', 'WPA2-PSK'=>'WPA2-PSK', 'WPA-PSK'=>'WPA-PSK', 'WEP'=>'WEP', 'OPEN'=>'OPEN');
    protected static $ENCRYPTION = array('TKIP/AES(CCMP)'=>'TKIP/AES(CCMP)', 'AES(CCMP)'=>'AES(CCMP)', 'TKIP'=>'TKIP', 'NONE'=>'NONE');
    protected static $PROTECTED_MANAGEMENT_FRAME = array('Disable'=>'Disable', 'Optional'=>'Optional', 'Mandatory'=>'Mandatory');

    public function getModel() {
        return "WifiSetting";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT wifi_setting.id, organization.name as organization_id, wifi_setting.ssid, '' as `password`, wifi_setting.country_code,";
        $sql .= " wifi_setting.description, wifi_setting.auth_mode, wifi_setting.encryption, wifi_setting.protected_management_frame,";
        $sql .= " CASE WHEN wifi_setting.hidden=0 THEN 'NO' WHEN wifi_setting.hidden=1 THEN 'YES' END AS hidden,";
        $sql .= " CASE WHEN wifi_setting.is_deleted=0 THEN 'NO' WHEN wifi_setting.is_deleted=1 THEN 'YES' END AS is_deleted,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, wifi_setting.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, wifi_setting.modified_at";
        $sql .= " FROM wifi_setting";
        $sql .= " LEFT JOIN organization ON organization.id = wifi_setting.organization_id";
        $sql .= " LEFT JOIN user c ON c.id = wifi_setting.created_by ";
        $sql .= " LEFT JOIN user m ON m.id = wifi_setting.modified_by ";
        $sql .= " WHERE wifi_setting.organization_id in (".implode(",", $_SESSION['organizationIdList']).") AND wifi_setting.is_deleted=0";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'ssid' => array('Label'=>'SSID', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'ssid', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'WifiSetting', 'field'=>'id'), 'maxlength'=>32),
            'password' => array('Label'=>'Password', 'Style'=>PASSWORD, 'Required'=>REQUIRED, 'dbFieldName'=>'password', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>true, 'visibleInEdit'=>false),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'countryCode' => array('Label'=>'Country Code', 'Style'=>OPTIONS, 'data'=>BaseController::$COUNTRY_CODES, 'dbFieldName'=>'country_code', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'authMode' => array('Label'=>'Authentication Mode', 'Style'=>OPTIONS, 'data'=>WifiSettingController::$AUTHENTICATION_MODE, 'dbFieldName'=>'auth_mode', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'encryption' => array('Label'=>'Encryption', 'Style'=>OPTIONS, 'data'=>WifiSettingController::$ENCRYPTION, 'dbFieldName'=>'encryption', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'protectedManagementFrame' => array('Label'=>'Protected Management Frame', 'Style'=>OPTIONS, 'data'=>WifiSettingController::$PROTECTED_MANAGEMENT_FRAME, 'dbFieldName'=>'protected_management_frame', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'hidden' => array('Label'=>'Hidden', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'hidden', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'isDeleted' => array('Label'=>'Is Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Wi-Fi Settings',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'ssid',
            'order'=>'asc'
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'))
        );
    }

    public function editEntity($id, $type) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        include VIEW.'editEntityWifiSetting.php';
    }

    public function savePassword($id, $params) {
        try {
            $response = new Response;
            $password = $params['password'];

            $error = false;
            $errorMesages = array();
            $validation = new Validation();

            if (!$validation->validateEmpty($password)) {
                $errorMesages = "Password can't be empty.";
                $error = true;
            }

            if (!$error) {
                $className = $this->getModel();
                $object = new $className();
                $entity = $object->get($id);
                $entity->changePassword($password);
                $response->code = 0;
                $response->message = $validation->getSiteMessage('changePassword');
            } else {
                $response->code = 1;
                $response->message = $errorMesages;
            }
            echo json_encode($response);
        } catch(Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "ERROR : ".$e->getMessage();
            echo json_encode($response);
        }
    }
}
?>
