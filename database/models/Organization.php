<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'Department.php';
include_once DB_MODEL.'ModuleAccess.php';

class Organization extends BaseModel {

    public static $tableName = 'organization';
    public static $fieldMap = array('id'=>'id', 'name'=>'name', 'description'=>'description', 'url'=>'url',
        'organizationAdministratorId'=>'organization_administrator_id', 'phone'=>'phone',
        'address'=>'address', 'city'=>'city', 'state'=>'state', 'zipcode'=>'zipcode', 'country'=>'country', 'logoImage'=>'logo_image', 'parentId'=>'parent_id',
        'organizationTypeId'=>'organization_type_id', 'isDeleted'=>'is_deleted', 'isActive'=>'is_active', 'configuration'=>'configuration',
        'timezone'=>'timezone', 'entryCompliantDuration'=>'entry_compliant_duration', 'exitCompliantDuration'=>'exit_compliant_duration', 'moduleAccessId'=>'module_access_id',
        'isPartner'=>'is_partner', 'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');
    public static $searchFields = "`name`, `description`";

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $description
    **/
    var $description;
    /**
    *@var $url
    **/
    var $url;
    /**
    * @var $organizationAdministratorId
    **/
    var $organizationAdministratorId;
    /**
    *@var $phone
    **/
    var $phone;
    /**
    *@var $address
    **/
    var $address;
    /**
    *@var $city
    **/
    var $city;
    /**
    *@var $state
    **/
    var $state;
    /**
    *@var $zipcode
    **/
    var $zipcode;
    /**
    *@var $country
    **/
    var $country;
    /**
    *@var $logoImage
    **/
    var $logoImage;
    /**
    *@var $parentId
    **/
    var $parentId;
    /**
    *@var $organizationTypeId
    **/
    var $organizationTypeId;
    /**
    *@var $isDeleted
    **/
    var $isDeleted;
    /**
    *@var $isActive
    **/
    var $isActive;
    /**
    *@var $configuration
    **/
    var $configuration;
    /**
    *@var $timezone
    **/
    var $timezone;
    /**
    *@var $entryCompliantDuration
    **/
    var $entryCompliantDuration;
    /**
    *@var $exitCompliantDuration
    **/
    var $exitCompliantDuration;
    /**
    *@var $moduleAccessId
    **/
    var $moduleAccessId;
    /**
    *@var $isPartner
    **/
    var $isPartner;
    /**
    *@var $createdBy
    **/
    var $createdBy;
    /**
    *@var $createdAt
    **/
    var $createdAt;
    /**
    *@var $modifiedBy
    **/
    var $modifiedBy;
    /**
    *@var $modifiedAt
    **/
    var $modifiedAt;

    public function __construct($values = array()) {
        foreach ($values as $k => $v) {
            $this->$k = $v;
        }
        return $this;
    }

    public static function getTableName() {
        return self::$tableName;
    }

    public static function getFieldMap() {
        return self::$fieldMap;
    }

    /**
     *initializes an Organization object
     *validates that all necessary field values are provided
     *@param $id integer the Organization id; pass an id <0 to get an empty Organization object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['name'])
                && isset($values['createdAt'])
            ) {
                $organization = new Organization($values);
                return $organization;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Organization; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT organization.id, organization.name, organization.description, organization.url,";
            $sql .= " CONCAT(u.first_name, ' ', u.last_name, ' (', u.email, ')') AS organization_administrator_id,";
            $sql .= " organization.phone, organization.address, organization.city, organization.state, organization.zipcode, organization.country, organization.logo_image,";
            $sql .= " po.name as parent_id, ot.name as organization_type_id, organization.entry_compliant_duration, organization.exit_compliant_duration,";
            $sql .= " CASE WHEN organization.is_deleted=0 THEN 'NO' WHEN organization.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CASE WHEN organization.is_partner=0 THEN 'NO' WHEN organization.is_partner=1 THEN 'YES' END AS is_partner,";
            $sql .= " CASE WHEN organization.is_active=0 THEN 'Inactive' WHEN organization.is_active=1 THEN 'Active' END AS is_active,";
            $sql .= " organization.configuration, organization.timezone, CONCAT(c.first_name, ' ', c.last_name) as created_by, organization.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, organization.modified_at, module_access.name AS module_access_id";
            $sql .= " FROM ".self::$tableName;
            $sql .= " LEFT JOIN user u ON u.id=organization.organization_administrator_id";
            $sql .= " LEFT JOIN user c ON c.id=organization.created_by";
            $sql .= " LEFT JOIN user m ON m.id=organization.modified_by";
            $sql .= " LEFT JOIN organization po ON po.id=organization.parent_id";
            $sql .= " LEFT JOIN module_access ON module_access.id=organization.module_access_id";
            $sql .= " LEFT JOIN organization_type ot ON ot.id=organization.organization_type_id WHERE organization.id=".$id;
        } else {
            $sql = "SELECT * FROM ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Organization);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the organization
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT organization.id, organization.name, organization.description, organization.url,";
            $sql .= " CONCAT(u.first_name, ' ', u.last_name, ' (', u.email, ')') AS organization_administrator_id,";
            $sql .= " organization.phone, organization.address, organization.city, organization.state, organization.zipcode, organization.country, organization.logo_image,";
            $sql .= " po.name as parent_id, ot.name as organization_type_id, organization.entry_compliant_duration, organization.exit_compliant_duration,";
            $sql .= " CASE WHEN organization.is_deleted=0 THEN 'NO' WHEN organization.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CASE WHEN organization.is_partner=0 THEN 'NO' WHEN organization.is_partner=1 THEN 'YES' END AS is_partner,";
            $sql .= " CASE WHEN organization.is_active=0 THEN 'Inactive' WHEN organization.is_active=1 THEN 'Active' END AS is_active,";
            $sql .= " organization.configuration, organization.timezone, CONCAT(c.first_name, ' ', c.last_name) as created_by, organization.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, organization.modified_at, module_access.name AS module_access_id";
            $sql .= " FROM ".self::$tableName;
            $sql .= " LEFT JOIN user u ON u.id=organization.organization_administrator_id";
            $sql .= " LEFT JOIN user c ON c.id=organization.created_by";
            $sql .= " LEFT JOIN user m ON m.id=organization.modified_by";
            $sql .= " LEFT JOIN organization po ON po.id=organization.parent_id";
            $sql .= " LEFT JOIN module_access ON module_access.id=organization.module_access_id";
            $sql .= " LEFT JOIN organization_type ot ON ot.id=organization.organization_type_id";
        } else {
            $sql = "SELECT * FROM ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Organization);
    }

    public static function getOrganizationsByUser($userId) {
        $sql = "SELECT * FROM ".self::$tableName." WHERE id in (";
        $sql .= "SELECT organization_id FROM user_organization_department WHERE user_id='".$userId."') and is_active=1 and is_deleted=0\n";
        $conn = DbUtil::connect();
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Organization);
    }

    public static function getOrganizationIdLists($organizationId, $orgIdArr=array(), $includeDetails=false) {
        $conn = DbUtil::connect();
        $orgIdListQry = "select id, name, parent_id from `organization` where parent_id=".$organizationId." and is_active=1 and is_deleted=0";

        if ($orgIdListRes = $conn->query($orgIdListQry)) {
            if ($orgIdListRes->num_rows > 0) {
                while ($orgIdListRec = $orgIdListRes->fetch_assoc()) {
                    if ($includeDetails) {
                        $orgIdArr[] = (object) array('id'=>$orgIdListRec['id'], 'name'=>$orgIdListRec['name'], 'parent_id'=>$orgIdListRec['parent_id']);
                    } else {
                        $orgIdArr[] = $orgIdListRec['id'];
                    }
                    $orgIdArr = Organization::getOrganizationIdLists($orgIdListRec['id'], $orgIdArr, $includeDetails);
                }
            } else {
                return $orgIdArr;
            }
            return $orgIdArr;
        }
        return $orgIdArr;
    }

    public static function getSubOrganizationList($organizationId) {
        $conn = DbUtil::connect();
        $organizationList = array();

        $sql = "WITH RECURSIVE org (id, name, parent_id, is_partner) AS (";
        $sql .= " SELECT id, name, parent_id, is_partner FROM organization WHERE parent_id=".$organizationId." and is_active=1 and is_deleted=0";
        $sql .= " UNION SELECT o.id, o.name, o.parent_id, o.is_partner FROM organization o INNER JOIN org ON o.parent_id=org.id";
        $sql .= " where o.is_active=1 and o.is_deleted=0) SELECT * FROM org ORDER BY name ASC";

        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $organizationList[$rec['id']] = array("id"=>$rec['id'], "parent_id"=>$rec['parent_id'], "name"=>$rec['name'], "is_partner"=>$rec['is_partner']);
        }
        return $organizationList;
    }

    public static function getModuleAccessByOrganizationId($organizationId) {
        $conn = DbUtil::connect();
        $moduleAccessPackage = array();
        $organization = Organization::get($organizationId);
        if ($organization->moduleAccessId > 0) {
            $moduleAccess = ModuleAccess::get($organization->moduleAccessId);
            $moduleAccessPackage = explode(',', $moduleAccess->packages);
        }
        return $moduleAccessPackage;
    }

    public static function getModuleAccessLevelByOrganizationId($organizationId) {
        $conn = DbUtil::connect();
        $moduleAccessLevel = '';
        $organization = Organization::get($organizationId);
        if ($organization->moduleAccessId > 0) {
            $moduleAccess = ModuleAccess::get($organization->moduleAccessId);
            $moduleAccessLevel = $moduleAccess->accessLevel;
        }
        return $moduleAccessLevel;
    }
}
?>
