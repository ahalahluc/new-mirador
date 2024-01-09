<?php
require_once (DB_MODEL.'DispenserDetail.php');

class DispenserDetailController extends BaseController {

    public function getModel() {
        return "DispenserDetail";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_detail.id, dispenser.name as dispenser_id, dispenser_detail.device_secret, ";
        $sql .= " CASE WHEN dispenser_detail.is_active=0 THEN 'Inactive' WHEN dispenser_detail.is_active=1 THEN 'Active' END AS is_active,";
        $sql .= " mac_address_sha, wifi_setting_id, wifi_setting_ssid, wifi_setting_update_id, wifi_activation_date,";
        $sql .= " CASE WHEN dispenser_detail.wifi_is_primary=0 THEN 'Secondary' WHEN dispenser_detail.wifi_is_primary=1 THEN 'Primary' END AS wifi_is_primary,";
        $sql .= " sanitization_base_counter,";
        $sql .= " CASE WHEN dispenser_detail.battery_email_notification=0 THEN 'Good' WHEN dispenser_detail.battery_email_notification=1 THEN 'Good to Low'";
        $sql .= " WHEN dispenser_detail.battery_email_notification=2 THEN 'Low to Critical' END AS battery_email_notification,";
        $sql .= " CASE WHEN dispenser_detail.liquid_email_notification=0 THEN 'Good' WHEN dispenser_detail.liquid_email_notification=1 THEN 'Good to Low'";
        $sql .= " WHEN dispenser_detail.liquid_email_notification=2 THEN 'Low to Critical' END AS liquid_email_notification,";
        $sql .= " CASE WHEN dispenser_detail.offline_dispenser_notification=0 THEN 'Active' WHEN dispenser_detail.offline_dispenser_notification=1";
        $sql .= " THEN 'Offline, mail sent' END AS offline_dispenser_notification, last_liquid_refill_date";
        $sql .= " FROM dispenser_detail";
        $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_detail.dispenser_id";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'DispenserDetail', 'field'=>'id')),
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'deviceSecret' => array('Label'=>'Device Secret', 'Style'=>TEXTFIELD, 'dbFieldName'=>'device_secret', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isActive' => array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$ACTIVESTATUS, 'Required'=>REQUIRED, 'dbFieldName'=>'is_active', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'macAddressSha' => array('Label'=>'Mac Address Sha', 'Style'=>TEXTFIELD, 'dbFieldName'=>'mac_address_sha', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'wifiSettingId' => array('Label'=>'Wifi Setting Id', 'Style'=>TEXTFIELD, 'dbFieldName'=>'wifi_setting_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'wifiSettingSsid' => array('Label'=>'SSID', 'Style'=>TEXTFIELD, 'dbFieldName'=>'wifi_setting_ssid', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'wifiIsPrimary' => array('Label'=>'Is Primary', 'Style'=>OPTIONS, 'data'=>BaseController::$PRIMARYSTATUS, 'Required'=>REQUIRED, 'dbFieldName'=>'wifi_is_primary', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'wifiSettingUpdateId' => array('Label'=>'Wifi Setting Update Id', 'Style'=>TEXTFIELD, 'dbFieldName'=>'wifi_setting_update_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'wifiActivationDate' => array('Label'=>'Wifi Activation Date', 'Style'=>DATE, 'dbFieldName'=>'wifi_activation_date', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'sanitizationBaseCounter' => array('Label'=>'Sanitization Base Counter', 'Style'=>TEXTFIELD, 'dbFieldName'=>'sanitization_base_counter', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'batteryEmailNotification' => array('Label'=>'Battery Email Notification', 'Style'=>OPTIONS, 'data'=>BaseController::$EMAILNOTIFICATIONSTATUS, 'dbFieldName'=>'battery_email_notification', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'liquidEmailNotification' => array('Label'=>'Liquid Email Notification', 'Style'=>OPTIONS, 'data'=>BaseController::$EMAILNOTIFICATIONSTATUS, 'dbFieldName'=>'liquid_email_notification', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'offlineDispenserNotification' => array('Label'=>'Offline Dispenser Notification', 'Style'=>OPTIONS, 'data'=>BaseController::$OFFLINEDISPENSERNOTIFICATIONSTATUS, 'dbFieldName'=>'offline_dispenser_notification', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lastLiquidRefillDate' => array('Label'=>'Last Liquid Refill Date', 'Style'=>DATE, 'dbFieldName'=>'last_liquid_refill_date', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Detail',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
        return array(
            'is_active'=>array('Label'=>'Active', 'Style'=>OPTIONS, 'data'=>BaseController::$ACTIVESTATUS),
            'wifi_is_primary'=>array('Label'=>'Primary', 'Style'=>OPTIONS, 'data'=>BaseController::$PRIMARYSTATUS),
            'wifi_activation_date'=>array('Label'=>'Activation Date', 'Style'=>DATEFILTER),
            'last_liquid_refill_date'=>array('Label'=>'Liquid Refill Date', 'Style'=>DATEFILTER)
        );
    }
}
?>
