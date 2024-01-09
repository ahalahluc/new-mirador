<?php
require_once (DB_MODEL.'DispenserConfiguration.php');
require_once (DB_MODEL.'Dispenser.php');

class DispenserConfigurationController extends BaseController {

    protected static $CONFIGURATIONTYPE = array('Motor | Timeout'=>'Motor | Timeout', 'Motor | Immediate'=>'Motor | Immediate', 'Persistent'=>'Persistent', 'Activity | Timeout'=>'Activity | Timeout', 'Custom'=>'Custom');
    protected static $WAKEUPTRIGGER = array('None'=>'None', 'Motor'=>'Motor', 'Motion'=>'Motion', 'Both'=>'Both');
    protected static $SLEEPTRIGGER = array('Immediate'=>'Immediate', 'Timeout'=>'Timeout', 'Never'=>'Never');
    public $searchFields = "`name`, `type`, `wake_up_trigger`, `sleep_trigger`";

    public function getModel() {
        return "DispenserConfiguration";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_configuration.id, dispenser_configuration.name, dispenser_configuration.type,";
        $sql .= " dispenser_configuration.wake_up_trigger, dispenser_configuration.sleep_trigger,";
        $sql .= " CASE WHEN dispenser_configuration.led_alert=0 THEN 'FALSE' WHEN dispenser_configuration.led_alert=1 THEN 'TRUE' END AS led_alert,";
        $sql .= " dispenser_configuration.interscan_period, dispenser_configuration.inactivity_timeout,";
        $sql .= " dispenser_configuration.checkin_threshold, dispenser_configuration.checkout_threshold, dispenser_configuration.hygiene_threshold,";
        $sql .= " dispenser_configuration.is_deleted FROM dispenser_configuration WHERE dispenser_configuration.is_deleted=0";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserConfiguration', 'field'=>'id')),
            'type' => array('Label'=>'Mode', 'Style'=>OPTIONS, 'data'=>DispenserConfigurationController::$CONFIGURATIONTYPE, 'Required'=>REQUIRED, 'dbFieldName'=>'type', 'onChange'=>'setOptions(this.value)', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'wakeUpTrigger' => array('Label'=>'Wake Up Trigger', 'Style'=>OPTIONS, 'data'=>DispenserConfigurationController::$WAKEUPTRIGGER, 'Required'=>REQUIRED, 'dbFieldName'=>'wake_up_trigger', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'sleepTrigger' => array('Label'=>'Sleep Trigger', 'Style'=>OPTIONS, 'data'=>DispenserConfigurationController::$SLEEPTRIGGER, 'Required'=>REQUIRED, 'dbFieldName'=>'sleep_trigger', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'ledAlert' => array('Label'=>'LED Light Alerts', 'Style'=>CHECKBOX, 'dbFieldName'=>'led_alert', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'interscanPeriod' => array('Label'=>'Inter-scan Period (sec)', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'interscan_period', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'inactivityTimeout' => array('Label'=>'Inactivity Timeout (sec)', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'inactivity_timeout', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'checkinThreshold' => array('Label'=>'Check-in Threshold (dBm)', 'Style'=>OPTIONS, 'Range'=>array(-150, -30), 'Required'=>REQUIRED, 'dbFieldName'=>'checkin_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'checkoutThreshold' => array('Label'=>'Checkout Threshold (dBm)', 'Style'=>OPTIONS, 'Range'=>array(-150, -30), 'Required'=>REQUIRED, 'dbFieldName'=>'checkout_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'hygieneThreshold' => array('Label'=>'Hygiene Threshold (dBm)', 'Style'=>OPTIONS, 'Range'=>array(-150, -30), 'Required'=>REQUIRED, 'dbFieldName'=>'hygiene_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Room Type Configuration',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'name',
            'order'=>'asc'
        );
    }

    public function getTopFilters() {
        return array(
            'type' => array('Label'=>'Mode', 'Style'=>OPTIONS, 'data'=>DispenserConfigurationController::$CONFIGURATIONTYPE)
        );
    }

    public function editEntity($id, $type) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        include VIEW.'editDispenserConfiguration.php';
    }

    public function saveEntity($id, $type, $params, $files) {
        try {
            $method = 'POST';
            $columns = $this->getColumnSpecs();
            $className = $this->getModel();
            $object = new $className();
            $entity = $object->get($id);
            $oldValue = $entity->toJSON($entity);
            $oldEntity = $object->get($id);
            $entity->ledAlert = 0;
            foreach ($params as $attribute=>$value) {
                if ($attribute != SAVE && property_exists($entity, $attribute)) {
                    if ($attribute == 'ledAlert') {
                        $entity->ledAlert = 1;
                    } else {
                        $entity->$attribute = $value;
                    }
                }
            }
            $response = new Response;
            if ($oldEntity == $entity) {
                $response->code = 1;
                $response->message = "No change detected";
            } else {
                $res = $entity->save();
                if ($res === true) {
                    Dispenser::updateDispenserForConfigurationChange($entity->id);
                    $this->createAdminEntry($id, $method, $className, $oldValue, $entity);
                    $response->code = 0;
                    $response->message = "SUCCESS";
                } else {
                    $response->code = 1;
                    $response->message = $res;
                }
            }
            echo json_encode($response);
        } catch (Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "ERROR : ".$e->getMessage();
            echo json_encode($response);
        }
        //$this->showList($type, false);
    }
}
?>
