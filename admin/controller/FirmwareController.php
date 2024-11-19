<?php
require_once (DB_MODEL.'Firmware.php');
require_once (DB_MODEL.'User.php');

class FirmwareController extends BaseController {

    public $searchFields = "`version`, `file_name`, `change_history`";
    protected static $FIRMWARETYPE = array('RTOS'=>'RTOS', 'BLE'=>'BLE');

    public function getModel() {
        return "Firmware";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT firmware.id, firmware.version, firmware.file_name, firmware.type, firmware.md5_checksum, firmware.change_history,";
        $sql .= " CASE WHEN firmware.is_deleted=0 THEN 'NO' WHEN firmware.is_deleted=1 THEN 'YES' END AS is_deleted,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, firmware.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, firmware.modified_at";
        $sql .= " FROM firmware";
        $sql .= " LEFT JOIN user c ON c.id=firmware.created_by";
        $sql .= " LEFT JOIN user m ON m.id=firmware.modified_by";
        $sql .= " WHERE firmware.is_deleted=0";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'version' => array('Label'=>'Version Number', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'version', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Firmware', 'field'=>'id')),
            'changeHistory' => array('Label'=>'Release Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'Required'=>REQUIRED, 'dbFieldName'=>'change_history', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'fileName' => array('Label'=>'File', 'Style'=>FILE, 'Required'=>REQUIRED, 'dbFieldName'=>'file_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'type' => array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>FirmwareController::$FIRMWARETYPE, 'Required'=>REQUIRED, 'dbFieldName'=>'type', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'md5Checksum' => array('Label'=>'MD5 Checksum', 'Style'=>TEXTFIELD, 'dbFieldName'=>'md5_checksum', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'isDeleted' => array('Label'=>'Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'Required'=>REQUIRED, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'OTA Firmware',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'version',
            'order'=>'asc'
        );
    }

    public function getTopFilters() {
        return array('type'=>array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>FirmwareController::$FIRMWARETYPE));
    }

    public function editEntity($id, $type) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        include VIEW.'editEntityFileUpload.php';
    }

    public function saveEntity($id, $type, $params, $files) {
        try {
            $validation = new Validation();
            $tableName = $this->getTableName();
            $method = 'POST';
            $columns = $this->getColumnSpecs();
            $formValidation = $this->validateForm($params, $columns, $tableName);
            $response = new Response;
            if (!$formValidation['error']) {
                $className = $this->getModel();
                $object = new $className();
                $entity = $object->get($id);
                $oldValue = $entity->toJSON($entity);
                foreach ($params as $attribute=>$value) {
                    if ($attribute != SAVE && property_exists($entity, $attribute)) {
                        $entity->$attribute = $value;
                    }
                }
                if ($id < 1) {
                    if (property_exists($entity, 'createdBy')) {
                        $entity->createdBy = $this->getUser()->id;
                    }
                    if (property_exists($entity, 'createdAt')) {
                        $entity->createdAt = gmdate('Y-m-d H:i:s');
                    }
                } else {
                    $method = 'PUT';
                    if (property_exists($entity, 'modifiedBy')) {
                        $entity->modifiedBy = $this->getUser()->id;
                    }
                    if (property_exists($entity, 'modifiedAt')) {
                        $entity->modifiedAt = gmdate('Y-m-d H:i:s');
                    }
                }
                $res = $entity->save();
                if ($res === true) {
                    if (!empty($files)) {
                        foreach ($files as $param=>$value) {
                            if ($value['size'] > 0) {
                                $tmpFile = $value['tmp_name'];
                                $imgInfo = pathinfo($value['name']);
                                $fileName = $value['name'];
                                $target = FIRMWARES.$fileName;
                                move_uploaded_file($tmpFile, $target);
                                $entity->md5Checksum = md5_file($target);
                                $entity->fileName = $fileName;
                                $entity->save();
                            }
                        }
                    }
                    $this->createAdminEntry($id, $method, $className, $oldValue, $entity);
                    $response->code = 0;
                    $response->message = "SUCCESS";
                } else {
                    $response->code = 1;
                    $response->message = $res;
                }
            } else {
                $response->code = 1;
                $response->message = $formValidation['message'];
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
