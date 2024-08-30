<?php
require_once (SERVICE_DIR.'DispenserService.php');

class DispenserController extends BaseController {
    public $service = null;
    private static $REQUIRED_PARAMS = array('id'=>'id', 'macAddress'=>'mac_address', 'status'=>'status', 'isDeleted'=>'is_deleted', 'createdBy'=>'created_by', 'createdAt'=>'created_at');

    public function __construct($request) {
        parent::__construct($request);
        $this->service = new DispenserService();
    }

    public function getService () {
        return $this->service;
    }

    public function device($args) {
        $result = array('code'=>404, 'message'=>'Not Found');
        $id = (!empty($args[1]))?$args[1]:((!empty($args[0]))?$args[0]:-1);
        if ($this->method === 'GET') {
            if ($id == 'configuration') {
                $result = $this->getService()->configuration($this->dispenserId);
            } else if ($id == 'update') {
                $fileLocation = APIBASE.FIRMWARE;
                $result = $this->getService()->getUpdate($this->dispenserId, $fileLocation);
            } else {
                $result = array('code'=>405, 'message'=>'Method Not Allowed');
            }
        } else if ($this->method === 'POST') {
            if ($id == 'update') {
                $updateData = json_decode((!empty($this->request))?$this->request:'{}');
                $result = $this->getService()->postUpdate($this->dispenserId, $updateData);
            } else if ($id == 'updateFirmwareVersion') {
                $versionData = json_decode((!empty($this->request))?$this->request:'{}');
                if (!empty($versionData) && property_exists($versionData, 'version')) {
                    $version = $versionData->version;
                    $bleVersion = (property_exists($versionData, 'ble_ver'))?$versionData->ble_ver:'';
                    $result = $this->getService()->updateFirmwareVersion($this->dispenserId, $version, $bleVersion);
                } else {
                    $result = array('code'=>400, 'message'=>'Required field(s) version is missing or empty');
                }
            } else if ($id == 'updateSSID') {
                $wifiData = json_decode((!empty($this->request))?$this->request:'{}');
                if (!empty($wifiData) && property_exists($wifiData, 'ssid')) {
                    $ssid = (!empty($wifiData) && !empty($wifiData->ssid))?$wifiData->ssid:false;
                    $result = $this->getService()->updateSSID($this->dispenserId, $ssid);
                } else {
                    $result = array('code'=>400, 'message'=>'Required field(s) ssid is missing or empty');
                }
            } else if ($id == 'resetConsumable') {
                $consumableData = json_decode((!empty($this->request))?$this->request:'{}');
                $consumableReset = (!empty($consumableData) && !empty($consumableData->consumable_reset))?$consumableData->consumable_reset:false;
                $dispenserTime = gmdate('Y-m-d H:i:s');
                if (!empty($consumableData) && !empty($consumableData->time)) {
                    $dispenserTime = trim(str_replace('.', '-', str_replace('UTC', '', $consumableData->time)));
                }
                $result = $this->getService()->resetConsumable($this->dispenserId, $consumableReset, $dispenserTime);
            } else {
                $result = array('code'=>405, 'message'=>'Method Not Allowed');
            }
        }

        $this->logApiCall($this->dispenserId, $result);
        return $result;

    }

    public function getDefaultFilters() {
        return parent::getDefaultFilters();
    }
}
?>
