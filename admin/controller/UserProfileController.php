<?php
require_once (DB_MODEL.'User.php');

class UserProfileController extends BaseController {

    public function getModel() {
        return "User";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT user.id, user.email, user.phone, user.first_name, user.last_name,";
        $sql .= " user.profile_image, user.entries_per_page, user.timezone,";
        $sql .= " GROUP_CONCAT(r.role) as role_id,";
        $sql .= " FROM user";
        $sql .= " LEFT JOIN user_organization_department uod on uod.user_id=user.id";
        $sql .= " LEFT JOIN user_role ur on ur.user_organization_department_id=uod.id";
        $sql .= " LEFT JOIN role r on r.id=ur.role_id";
        return $sql;
    }

    public function getGroupBySqlForTable() {
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'firstName' => array('Label'=>'First Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'first_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lastName' => array('Label'=>'Last Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'last_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'email' => array('Label'=>'Email', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'email', 'Enabled'=>false, 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'phone' => array('Label'=>'Phone', 'Style'=>TEXTFIELD, 'dbFieldName'=>'phone', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'roleId' => array('Label'=>'Role', 'Style'=>OPTIONS, 'sql'=>BaseController::getSqlWithSuffix(BaseController::$ROLESQL, BaseController::$ROLEPERMISSIONARRAY[$this->getUserRole()]), 'Required'=>REQUIRED, 'dbFieldName'=>'role_id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'profileImage' => array('Label'=>'Profile Image', 'Style'=>TEXTFIELD, 'dbFieldName'=>'profile_image', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'entriesPerPage' => array('Label'=>'Entries Per Page', 'Style'=>OPTIONS, 'data'=>array(10=>10, 25=>25, 50=>50, 100=>100), 'dbFieldName'=>'entries_per_page', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'timezone' => array('Label'=>'Timezone', 'Style'=>OPTIONS, 'dbFieldName'=>'timezone', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'offlineDispenserNotification' => array('Label'=>'Phone', 'Style'=>TEXTFIELD, 'dbFieldName'=>'offline_dispenser_notification', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'liquidBatteryNotification' => array('Label'=>'Phone', 'Style'=>TEXTFIELD, 'dbFieldName'=>'liquid_battery_notification', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'tagExpiryNotification' => array('Label'=>'Phone', 'Style'=>TEXTFIELD, 'dbFieldName'=>'tag_expiry_notification', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Profile',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $otherData = $entity->getOrganizationDepartmentRoleData();
        include VIEW.'listUserProfile.php';
    }

    public function editEntity($id, $type) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        include VIEW.'editEntityUserProfile.php';
    }

    public function saveEntity($id, $type, $params, $files) {
        $response = new Response;
        $updateUser = false;
        if (!empty($params['profileImage'])) {
            $data = $params["profileImage"];
            $image_array_1 = explode(";", $data);
            $image_array_2 = explode(",", $image_array_1[1]);
            $data = base64_decode($image_array_2[1]);
            $fileName = $id.'.png';
            $imageName = PROFILE_IMAGES.$fileName;
            file_put_contents($imageName, $data);
            $updateUser = true;
        } else if (isset($params['profileImage']) && empty($params['profileImage'])) {
            $fileName = "";
            $updateUser = true;
        } else if (!empty($params)) {
            $updateUser = true;
        }

        if ($updateUser) {
            $method = 'PUT';
            $columns = $this->getColumnSpecs();
            $className = $this->getModel();
            $object = new $className();
            $entity = $object->get($id);
            $oldValue = $entity->toJSON($entity);
            if (isset($fileName)) {
                $entity->profileImage = $fileName;
            }

            foreach ($params as $key=>$value) {
                if ($key != 'profileImage' && property_exists($entity, $key)) {
                    $entity->$key = $value;
                }
            }

            if (!array_key_exists('offlineDispenserNotification', $params)) {
                $entity->offlineDispenserNotification = 0;
            }
            if (!array_key_exists('liquidBatteryNotification', $params)) {
                $entity->liquidBatteryNotification = 0;
            }
            if (!array_key_exists('tagExpiryNotification', $params)) {
                $entity->tagExpiryNotification = 0;
            }

            if (property_exists($entity, 'modifiedBy')) {
                $entity->modifiedBy = $this->getUser()->id;
            }
            if (property_exists($entity, 'modifiedAt')) {
                $entity->modifiedAt = gmdate('Y-m-d H:i:s');
            }

            $res = $entity->save();
            if ($res === true) {
                if (isset($fileName)) {
                    $_SESSION['user']->profileImage = $fileName;
                }
                $_SESSION['user']->entriesPerPage = $entity->entriesPerPage;
                $this->createAdminEntry($id, $method, $className, $oldValue, $entity);
                $response->code = 0;
                $response->message = "SUCCESS";
            } else {
                $response->code = 1;
                $response->message = $res;
            }
        }
        echo json_encode($response);
    }
}
