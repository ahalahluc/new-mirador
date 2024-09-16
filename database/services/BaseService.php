<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'BaseModel.php';
include_once DB_MODEL.'ApiLog.php';
include_once DB_MODEL.'DispenserHistory.php';

abstract class BaseService {

    public function getModel() {
        return null;
    }

    public function get($id, $filters=null) {
        $className = $this->getModel();
        $result = $className::get($id);
        if ($result != null) {
            if (!empty($filters)) {
                if (isset($filters['user_id'])) {
                    if (property_exists($result, 'userId')) {
                        if ($result->userId != $filters['user_id']) {
                            return array('noAccessToResource', 1);
                        }
                    }
                }
                if (isset($filters['user_id'])) {
                    if (property_exists($result, 'tenantId')) {
                        if ($result->tenantId != $filters['tenant_id']) {
                            return array('noAccessToResource', 1);
                        }
                    }
                }
            }
            return $result;
        }
        return null;
    }

    public function getList($filters) {
        $className = $this->getModel();
        $tableName = $className::getTableName();
        $fieldMap = $className::getFieldMap();
        return $className::find($filters, $tableName, $fieldMap);
    }

    public function getFilteredByDate($filters, $fieldName, $startDate, $endDate, $negation) {
        $className = $this->getModel();
        $tableName = $className::getTableName();
        $fieldMap = $className::getFieldMap();
        return $className::findByDateFilters($filters, $tableName, $fieldMap, $fieldName, $startDate, $endDate, $negation);
    }

    public function getCount($filters) {
        $className = $this->getModel();
        $tableName = $className::getTableName();
        $fieldMap = $className::getFieldMap();
        $data = $className::getCount($filters, $tableName, $fieldMap);
        $responseObject = new stdClass;
        $responseObject->count = $data;
        return $responseObject;
    }

    public function create($data) {
        $className = $this->getModel();
        $object = new $className();
        $updated = $object->fromJSON($data);
        if ($updated === true) {
            $res = $object->save();
            if ($res === true) {
                $object = $object::get($object->id);
                return $object;
            } else {
                return array($res, 1);
            }
        } else {
            return array("nothingToUpdate", 1);
        }
    }

    public function update($id, $data) {
        $className = $this->getModel();
        $classInstance = new $className();
        $object = $classInstance::get($id);
        if (isset($object) && !empty($object) && $object->id == $id) {
            $updated = $object->fromJSON($data);
            if ($updated === true) {
                $res = $object->save();
                if ($res === true) {
                    $response = array("success", 0);
                } else {
                    $response = array($res, 1);
                }
            } else {
                $response = array("nothingToUpdate", 1);
            }
        } else {
            $response = array("invalidUri", 1);
        }
        return $response;
    }

    public function delete($id) {
        $className = $this->getModel();
        $classInstance = new $className();
        $object = $classInstance::get($id);
        if (isset($object) && !empty($object) && $object->id == $id) {
            $res = $object->delete();
            if ($res === true) {
                $response = array("deleted", 0);
            } else {
                $response =  array($res, 1);
            }
        } else {
            $response = array("invalidUri", 1);
        }
        return $response;
    }

    public function deleteAll($objects) {
        $response = null;
        try {
            if (!empty($objects)) {
                $count = 0;
                foreach ($objects as $object) {
                    $res = $object->delete();
                    if ($res === true) {
                        $count++;
                    }
                }
                $response = array($count." Record(s) Deleted Successfully", 0);
            } else {
                $response = array("invalidUri", 1);
            }
        } catch(Exception $e) {
            $response = array($e->getMessage(), 1);
        }
        return $response;
    }

    public function getipaddress() {
        $ipaddress = "";
        if (isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] != "") {
            $ipaddress  = $_SERVER['REMOTE_ADDR'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && $_SERVER['HTTP_X_FORWARDED_FOR'] != "") {
            $ipaddress  = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else if (getenv('HTTP_X_FORWARDED_FOR') && trim(getenv('HTTP_X_FORWARDED_FOR')) != "") {
            $ipaddress  = getenv('HTTP_X_FORWARD_FOR');
        }
        return $ipaddress;
    }

    public function logApiCall($id, $url, $requestHeader, $request, $response) {
        try {
            $requestObj = $request;
            if (!is_array($request)) {
                $requestObj = json_decode($request, true);
            }
            $apiLog = new ApiLog;
            $apiLog->dispenserId = $id;
            $apiLog->requestedAt = gmdate('Y-m-d H:i:s');
            if (isset($requestObj['status']) && isset($requestObj['status']['time'])) {
                if (!empty($response['eventTime'])) {
                    $apiLog->eventTime = $response['eventTime'];
                } else {
                    $apiLog->eventTime = $requestObj['status']['time'];
                }
            } else {
                $apiLog->eventTime = $apiLog->requestedAt;
            }
            $apiLog->url = $url;
            $apiLog->header = json_encode($requestHeader);
            $apiLog->requestBody = trim(json_encode($request), '"');
            $apiLog->response = json_encode($response);
            $apiLog->responseCode = $response['code'];
            $apiLog->save();
        } catch (Exception $e) {
            // Do nothing
        }
    }

    public function createOnlineDispenserHistory($dispenserId, $dispenserTime) {
        $dispenserHistory = new DispenserHistory();
        $dispenserHistory->dispenserId = $dispenserId;
        $dispenserHistory->status = 1;
        $dispenserHistory->createdAt = $dispenserTime;
        $dispenserHistory->save();
    }
}
?>
