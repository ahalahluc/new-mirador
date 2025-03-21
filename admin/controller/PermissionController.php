<?php
require_once (DB_MODEL.'Permission.php');

class PermissionController extends BaseController {

    private static $OPERATIONLIST = array('GET'=>'GET', 'POST'=>'POST', 'PUT'=>'PUT', 'DELETE'=>'DELETE');
    private static $ENTITYLIST = array('ADMINLOG'=>'ADMINLOG', 'APILOG'=>'APILOG', 'ASYNCHRONOUSDOWNLOAD'=>'ASYNCHRONOUSDOWNLOAD', 'BATTERYHISTORY'=>'BATTERYHISTORY',
            'COMPLIANTEVENTS'=>'COMPLIANTEVENTS', 'DEPARTMENT'=>'DEPARTMENT', 'DISPENSER'=>'DISPENSER', 'DISPENSERACTIVITY'=>'DISPENSERACTIVITY',
            'DISPENSERSTATUS'=>'DISPENSERSTATUS', 'DISPENSERCONFIGURATION'=>'DISPENSERCONFIGURATION', 'DISPENSERDETAIL'=>'DISPENSERDETAIL', 'DISPENSERMODEL'=>'DISPENSERMODEL',
            'DISPENSERCONFIGURATIONUPDATELOG'=>'DISPENSERCONFIGURATIONUPDATELOG', 'DISPENSERGROUP'=>'DISPENSERGROUP', 'DISPENSERHISTORY'=>'DISPENSERHISTORY',
            'DISPENSEROFFLINEHISTORY'=>'DISPENSEROFFLINEHISTORY', 'DISPENSERBATTERYHISTORY'=>'DISPENSERBATTERYHISTORY', 'DISPENSERTAGACTIVITY'=>'DISPENSERTAGACTIVITY',
            'DISPENSERACTIVITYHISTORY'=>'DISPENSERACTIVITYHISTORY', 'DISPENSEREVENTHISTORY'=>'DISPENSEREVENTHISTORY', 'DISPENSERROLLUP'=>'DISPENSERROLLUP', 'EMAIL'=>'EMAIL',
            'FIRMWARE'=>'FIRMWARE', 'HARDWARECONFIGURATION'=>'HARDWARECONFIGURATION', 'LIQUIDTHRESHOLD'=>'LIQUIDTHRESHOLD', 'MODULEACCESS'=>'MODULEACCESS',
            'MAINTENANCEMONITORING'=>'MAINTENANCEMONITORING', 'ORDER'=>'ORDER', 'ORGANIZATION'=>'ORGANIZATION', 'ORGANIZATIONHIERARCHY'=>'ORGANIZATIONHIERARCHY',
            'ORGANIZATIONTYPE'=>'ORGANIZATIONTYPE', 'PERMISSION'=>'PERMISSION', 'PRODUCT'=>'PRODUCT', 'ROLE'=>'ROLE', 'ROLEPERMISSION'=>'ROLEPERMISSION',
            'STAFF'=>'STAFF', 'STAFFACTIVITY'=>'STAFFACTIVITY', 'STAFFPERFORMANCE'=>'STAFFPERFORMANCE', 'MISSEDOPPORTUNITIES'=>'MISSEDOPPORTUNITIES', 'TAG'=>'TAG',
            'TAGHISTORY'=>'TAGHISTORY', 'TOTALEVENTS'=>'TOTALEVENTS', 'UNASSIGNEDTAGS'=>'UNASSIGNEDTAGS', 'UNRESPONSIVEUSERS'=>'UNRESPONSIVEUSERS', 'USER'=>'USER',
            'USERENTRYREPORT'=>'USERENTRYREPORT', 'USERPROFILE'=>'USERPROFILE', 'USERTYPE'=>'USERTYPE', 'USERSNAPSHOT'=>'USERSNAPSHOT', 'USERTOTALEVENTS'=>'USERTOTALEVENTS',
            'WIFISETTING'=>'WIFISETTING');

    public $searchFields = "entity, operation";

    public function getModel() {
        return "Permission";
    }

    public function getSqlForTable($type) {
        if ($this->getUser()->id == 1) {
            $sql = "select * from permission";
        } else {
            $sql = "select * from permission";
        }
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'Permission', 'field'=>'id')),
            'entity' => array('Label'=>'Entity', 'Style'=>OPTIONS, 'data'=>PermissionController::$ENTITYLIST, 'Required'=>REQUIRED, 'dbFieldName'=>'entity', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'operation' => array('Label'=>'Operation', 'Style'=>OPTIONS, 'data'=>PermissionController::$OPERATIONLIST, 'Required'=>REQUIRED, 'dbFieldName'=>'operation', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'description' => array('Label'=>'Description', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Permission',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
        return array(
            'entity'=>array('Label'=>'Entity', 'Style'=>OPTIONS, 'data'=>PermissionController::$ENTITYLIST),
            'operation' => array('Label'=>'Operation', 'Style'=>OPTIONS, 'data'=>PermissionController::$OPERATIONLIST)
        );
    }
}
