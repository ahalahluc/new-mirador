<?php
require_once (DB_MODEL.'AsynchronousDownload.php');

class AsynchronousDownloadController extends BaseController {

    public function getModel() {
        return "AsynchronousDownload";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT * FROM asynchronous_download";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'userId' => array('Label'=>'User Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'AsynchronousDownload',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
        return array();
    }

    public function saveEntity($id, $type, $params, $files) {
        try {
            $method = 'POST';
            $className = $this->getModel();
            $object = new $className();
            $entity = $object->get($id);
            $oldValue = $entity->toJSON($entity);
            foreach ($params as $attribute=>$value) {
                if ($attribute != SAVE && property_exists($entity, $attribute)) {
                    if ($attribute == 'query') {
                        $entity->$attribute = $_SESSION['listDataQuery'];
                    } else {
                        $entity->$attribute = $value;
                    }
                }
            }
            $entity->userId = $this->getUser()->id;
            $entity = $this->updateEntityDates($entity);
            if ($id >= 1) {
                $method = 'PUT';
            }
            $res = $entity->save();
            $response = new Response;
            if ($res === true) {
                $this->createAdminEntry($entity->id, $method, $className, $oldValue, $entity);
                $response->code = 0;
                $response->message = "SUCCESS";
            } else {
                $response->code = 1;
                $response->message = $res;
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
