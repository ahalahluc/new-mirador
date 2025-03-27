<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_UTIL.'modelUtil.php';

abstract class BaseModel {

    public static $ignoreUpdateList = array('id', 'createdBy', 'modifiedBy');
    public static $createSkipFields = array('id','modified_at', 'modified_by');
    public static $updateSkipFields = array('id', 'created_by', 'created_at', 'user_name');
    public static $useEscape = array('name', 'description', 'first_name', 'last_name', 'query', 'change_history', 'address', 'city', 'ssid');

    public function getId() {
        return $this->id;
    }

    public static function getCriteriaSql($sql, $filters, $fieldMap) {
        $conn = DbUtil::connect();
        $finalSql = $sql;
        foreach ($fieldMap as $key=>$field) {
            if (array_key_exists($field, $filters) && !empty($filters[$field])) {
                if (in_array($field, self::$useEscape)) {
                    $finalSql .= " AND ".$field."='".mysqli_real_escape_string($conn, $filters[$field])."'\n";
                } else {
                    $finalSql .= " AND ".$field."='".$filters[$field]."'\n";
                }
            }
        }
        mysqli_close($conn);
        if (array_key_exists('sortBy', $filters)) {
            $finalSql .= " ORDER BY ".$filters['sortBy'];
        }
        if (array_key_exists('sortOrder', $filters)) {
            if (strtoupper($filters['sortOrder']) == 'ASC') {
                $finalSql .= " ASC\n";
            } else if (strtoupper($filters['sortOrder']) == 'DESC') {
                $finalSql .= " DESC\n";
            }
        }
        if (array_key_exists('limit', $filters)) {
            $finalSql .= "\n LIMIT ".$filters['limit']."\n";
        }
        if (array_key_exists('offset', $filters)) {
            $finalSql .= " OFFSET ".$filters['offset']."\n";
        }
        return $finalSql;
    }

    public static function getCount($filters, $tableName, $fieldMap) {
        $count = 0;
        $sql = "SELECT count(*) as count FROM ".$tableName." WHERE 1=1\n";
        $sql = BaseModel::getCriteriaSql($sql, $filters, $fieldMap);
        $conn = DbUtil::connect();
        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res !== false) {
            $row = $res->fetch_assoc();
            if (isset($row['count']) && !empty($row['count'])) {
                $count = $row['count'];
            }
        }
        return $count;
    }

    public static function find($filters, $tableName, $fieldMap) {
        $count = 0;
        $sql = "SELECT * FROM ".$tableName." WHERE 1=1\n";
        $sql = BaseModel::getCriteriaSql($sql, $filters, $fieldMap);
        $conn = DbUtil::connect();
        $res = DbUtil::getSelectResult($conn, $sql);
        $className = ModelUtil::getClassName($tableName);
        return BaseModel::renderResultSet($res, $fieldMap, $className);
    }

    /**
     * Used to filter record set based on date field.
     *
     * return record between start date and end date if both are given, filters only for less than if only start date is given.
     *
     * @param $filters filters
     * @param $tableName name of tableName
     * @param $fieldMap field map
     * @param $fieldName name of date field
     * @param $startDate start date
     * @param $endDate end date - optional
     * @param $negation boolean, true if want to negate condition, false otherwise
     */
    public static function findByDateFilters($filters, $tableName, $fieldMap, $fieldName, $startDate, $endDate=null, $negation=null) {
        $negatedOperator = "";
        $comparisionOperator = " >= '";
        if ($negation) {
            $negatedOperator = " NOT ";
            $comparisionOperator = " < '";
        }
        $sql = "SELECT * FROM ".$tableName." WHERE 1=1\n";
        if ($fieldName) {
            if ($startDate && $endDate) {
                $sql = $sql." AND ".$fieldName.$negatedOperator." BETWEEN '".$startDate."' AND '".$endDate."'\n";
            }
            if ($startDate && !$endDate) {
                $sql = $sql." AND ".$fieldName.$comparisionOperator.$startDate."'\n";
            }
        }
        $sql = BaseModel::getCriteriaSql($sql, $filters, $fieldMap);
        $conn = DbUtil::connect();
        $res = DbUtil::getSelectResult($conn, $sql);
        $className = ModelUtil::getClassName($tableName);
        return BaseModel::renderResultSet($res, $fieldMap, $className);
    }

    /**
     * Used to parse json string and populate the data to the object.
     * Note: If array is given as a field value, it saves as json string
     */
    public function fromJSON($jsonString) {
        $changed = false;
        $requestObj = json_decode($jsonString, true);
        foreach ($this->getFieldMap() as $field=>$key) {
            if (array_key_exists($field, $requestObj)) {
                if (is_array($requestObj[$field])) {
                    $this->$field = json_encode($requestObj[$field]);
                } else {
                    $this->$field = $requestObj[$field];
                }
                if (!in_array($field, self::$ignoreUpdateList)) {
                    $changed = true;
                }
            }
        }
        return $changed;
    }

    public function toJSON() {
        return json_encode($this);
    }

    public function delete() {
        $conn = DbUtil::connect();
        $id = $this->getId();
        if (in_array('is_deleted', $this->getFieldMap())) {
            $sql = "UPDATE ".$this->getTableName()." set is_deleted=1 WHERE id='".$id."'\n";
        } else {
            $sql = "DELETE FROM ".$this->getTableName()." WHERE id='".$id."'\n";
        }
        $res = DbUtil::deleteRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        }
        mysqli_close($conn);
        return $res;
    }

    /**
     * @param $res mysqli_result
     * @return array
     * @throws Exception
     */
    public static function dbToObject($row, $fieldMap) {
        $values = array();
        if (!empty($row) && !empty($fieldMap)) {
            foreach ($fieldMap as $phpField=>$dbField) {
                if (array_key_exists($dbField, $row)) {
                    $values[$phpField] = $row[$dbField];
                }
            }
        }
        return $values;
    }

    public static function renderResultSet($resultSet, $map, $class) {
        if ($resultSet != null) {
            while ($row = $resultSet->fetch_assoc()) {
                $values = self::dbToObject($row, $map);
                $object = $class::get($row['id'], $values);
                if (!empty($object) && $object instanceof $class) {
                    $objects[] = $object;
                }
            }
            if(!empty($objects)) {
                return $objects;
            }
        }
        return false;
    }

    public static function globalSearch($className, $searchString, $organizationIdsList) {
        $conn = DbUtil::connect();
        $searchResult = array();

        $sql = "SELECT concat('".$className."', ' = ', `id`) AS `id`, `name` FROM ".$className::$tableName." WHERE (";
        $searchFieldsList = explode(",", $className::$searchFields);
        foreach($searchFieldsList as $field) {
            $sql .= trim($field)." LIKE '%".trim($searchString)."%' OR ";
        }
        $sql = rtrim($sql, " OR ");
        $sql .= ")";
        if ($className != 'Organization') {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).")";
        } else {
            $sql .= " AND id IN (".implode(",", $organizationIdsList).")";
        }

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $searchResult[$rec['id']] = $rec['name'];
            }
        }
        return $searchResult;
    }

    public function save() {
        $insert = true;
        if ($this->id > 0) {
            $insert = false;
        }

        $conn = DbUtil::connect();

        if ($insert) {
            $sql = "insert into ".$this->getTableName()." set ";
            foreach ($this->getFieldMap() as $key=>$dbField) {
                if (!in_array($dbField, self::$createSkipFields)) {
                    if (property_exists($this, $key)) {
                        if ((str_ends_with($dbField, '_by') || $dbField == 'is_deleted' || $dbField == 'is_active' || $dbField == 'dispenser_type' || $dbField == 'dispenser_compliant_events') && empty($this->$key)) {
                            $sql .= $dbField."=0, ";
                        } elseif ((str_ends_with($dbField, '_id') || str_ends_with($dbField, '_date') || str_ends_with($dbField, '_at') || $dbField=='last_api_call_received') && empty($this->$key)) {
                            $sql .= $dbField."=null, ";
                        } elseif (in_array($dbField, self::$useEscape) && !empty($this->$key)) {
                            $sql .= $dbField."='".mysqli_real_escape_string($conn, $this->$key)."', ";
                        } elseif (!empty($this->$key)) {
                            $sql .= $dbField."='".$this->$key."', ";
                        }
                    }
                }
            }
            $sql = rtrim($sql, ", ");
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                foreach ($this->getFieldMap() as $key=>$dbField) {
                    if (!in_array($dbField, self::$updateSkipFields)) {
                        if (property_exists($this, $key)) {
                            if ((str_ends_with($dbField, '_by') || $dbField == 'is_deleted' || $dbField == 'is_active' || $dbField == 'dispenser_type' || $dbField == 'dispenser_compliant_events') && empty($this->$key)) {
                                $sql .= $dbField."=0, ";
                            } elseif ((str_ends_with($dbField, '_id') || str_ends_with($dbField, '_date') || str_ends_with($dbField, '_at') || $dbField=='last_api_call_received') && empty($this->$key)) {
                                $sql .= $dbField."=null, ";
                            } elseif (in_array($dbField, self::$useEscape)) {
                                $sql .= $dbField."='".mysqli_real_escape_string($conn, $this->$key)."', ";
                            } else {
                                $sql .= $dbField."='".$this->$key."', ";
                            }
                        }
                    }
                }
                $sql = rtrim($sql, ", ");
                $sql .= " where id=".$this->id;
            } else {
                return 'Failed to perform '.$this->getTableName().' operation, please verify your input.';
            }
        }

        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        } else if ($insert) {
            $this->id = $conn->insert_id;
        }
        mysqli_close($conn);
        return $res;
    }

    public static function checkEntityPermission($tableName, $entityId, $organizationIdsList, $userRolePermission) {
        $entityList = array('tag', 'dispenser', 'dispenser_group', 'user', 'wifi_setting', 'department', 'organization', 'dispenser_tag_activity', 'tag_history');

        if (in_array($tableName, $entityList)) {
            if ($tableName == 'organization') {
                if (in_array($entityId, $organizationIdsList)) {
                    return true;
                }
                return false;
            } else {
                $conn = DbUtil::connect();
                if ($tableName == 'user') {
                    $sql = "SELECT count(uod.id) AS count FROM user_organization_department uod LEFT JOIN user_role ur ON ur.user_organization_department_id=uod.id";
                    $sql .= " WHERE user_id=".$entityId." AND organization_id in (".implode(",", $organizationIdsList).")";
                    $sql .= " AND ur.role_id in (".$userRolePermission.")";
                } else {
                    $sql = "SELECT count(*) AS count FROM ".$tableName." WHERE id=".$entityId;
                    $sql .= " AND organization_id in (".implode(",", $organizationIdsList).")";
                }
                if ($res = DbUtil::getSelectResult($conn, $sql)) {
                    $row = $res->fetch_assoc();
                    if (!empty($row['count']) && $row['count'] > 0) {
                        return true;
                    }
                }
                return false;
            }
        }
        return true;
    }
}
?>
