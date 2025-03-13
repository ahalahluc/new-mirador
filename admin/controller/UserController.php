<?php
include_once CONTROLLER.'BulkActionController.php';
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'UserType.php');
require_once (DB_MODEL.'UserOrganizationDepartment.php');
require_once (DB_MODEL.'UserRole.php');
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'Role.php');
require_once (ADMIN_UTIL.'RenderUtil.php');

class UserController extends BulkActionController {

    public $searchFields = "`user`.`first_name`, `user`.`last_name`, `user`.`email`, `user`.`phone`";
    protected static $TAGSQL = 'select `id` as value, `name` as name from tag where is_active=1 and is_deleted=0 and (activation_date IS NULL OR DATEDIFF(DATE_ADD(activation_date, INTERVAL lifespan WEEK), CURDATE())>0) and (user_id is null or user_id=0)';
    private $hasEditPermission = true;

    public function getModel() {
        return "User";
    }

    public function getSqlForTable($type) {
        $userRoleIds = $this->getUserRoleIdsList();
        $sql = "SELECT user.id, user.email, '' as `password`, user.phone, user.first_name, user.last_name, user.description,";
        $sql .= " CASE WHEN user.is_deleted=0 THEN 'NO' WHEN user.is_deleted=1 THEN 'YES' END AS is_deleted,";
        $sql .= " CASE WHEN user.is_active=0 THEN 'Inactive' WHEN user.is_active=1 THEN 'Active' END AS is_active, user.external_id, user.created_at,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, user.modified_at, CONCAT(m.first_name, ' ', m.last_name) as modified_by,";
        $sql .= " user.profile_image, ut.name as user_type_id, user.invalid_login_attempts, user.entries_per_page, user.timezone,";
        $sql .= " GROUP_CONCAT(r.role) as role_id, GROUP_CONCAT(organization.id) AS org_id, GROUP_CONCAT(organization.name) AS organization_id,";
        $sql .= " GROUP_CONCAT(department.id) as dept_id, GROUP_CONCAT(department.name) as department_id,";
        $sql .= " COALESCE((SELECT t.id FROM tag t WHERE t.user_id=user.id AND t.is_active=1 ORDER BY t.id LIMIT 1),";
        $sql .= " (SELECT t.id FROM tag t WHERE t.user_id=user.id AND t.is_active=0 ORDER BY t.id LIMIT 1),";
        $sql .= " (SELECT t.id FROM tag t WHERE t.user_id=user.id AND t.is_active=2 ORDER BY t.id LIMIT 1)) AS t_id,";
        $sql .= " COALESCE((SELECT t.name FROM tag t WHERE t.user_id=user.id AND t.is_active=1 ORDER BY t.id LIMIT 1),";
        $sql .= " (SELECT t.name FROM tag t WHERE t.user_id=user.id AND t.is_active=0 ORDER BY t.id LIMIT 1),";
        $sql .= " (SELECT t.name FROM tag t WHERE t.user_id=user.id AND t.is_active=2 ORDER BY t.id LIMIT 1)) AS tag_id,";
        $sql .= " COALESCE((SELECT 'Active' FROM tag t WHERE t.user_id=user.id AND t.is_active=1 ORDER BY t.id LIMIT 1),";
        $sql .= " (SELECT 'Inactive' FROM tag t WHERE t.user_id=user.id AND t.is_active=0 ORDER BY t.id LIMIT 1),";
        $sql .= " (SELECT 'Expired' FROM tag t WHERE t.user_id=user.id AND t.is_active=2 ORDER BY t.id LIMIT 1)) AS tag_status";
        $sql .= " from user LEFT JOIN user c ON c.id = user.created_by";
        $sql .= " LEFT JOIN user m ON m.id=user.modified_by";
        $sql .= " LEFT JOIN user_type ut ON ut.id=user.user_type_id";
        $sql .= " LEFT JOIN user_organization_department uod on uod.user_id=user.id";
        $sql .= " LEFT JOIN organization on organization.id=uod.organization_id";
        $sql .= " LEFT JOIN department on department.id=uod.department_id";
        $sql .= " LEFT JOIN user_role ur on ur.user_organization_department_id=uod.id";
        $sql .= " LEFT JOIN role r on r.id=ur.role_id";
        $sql .= " WHERE user.is_deleted=0 AND uod.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        $sql .= " AND ur.role_id in (".$userRoleIds.")";
        return $sql;
    }

    public function getAdditionalConditionForTable($filterSql="") {
        if (empty($filterSql) || (!empty($filterSql) && strpos($filterSql, 'is_active') === false)) {
            $sql = " user.is_active=1";
            return $sql;
        }
        return "";
    }

    public function getGroupBySqlForTable() {
        $sql = " GROUP BY user.id";
        return $sql;
    }

    public function getColumnSpecs() {
        $userRoleIds = $this->getUserRoleIdsList();
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>$this->hasEditPermission, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'lastName' => array('Label'=>'Last Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'last_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'User', 'field'=>'id')),
            'firstName' => array('Label'=>'First Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'first_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'email' => array('Label'=>'Email', 'Style'=>TEXTFIELD, 'dbFieldName'=>'email', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'roleId' => array('Label'=>'Role', 'Style'=>OPTIONS, 'sql'=>BaseController::getSqlWithSuffix(BaseController::$ROLESQL, $userRoleIds), 'Required'=>REQUIRED, 'dbFieldName'=>'role_id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'password' => array('Label'=>'Password', 'Style'=>PASSWORD, 'dbFieldName'=>'password', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'setDepartment(\'organizationId\', \'departmentId\'); setTag(\'organizationId\', \'tagId\', \'id\');', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id', 'multipleValue'=>true)),
            'departmentId' => array('Label'=>'Department', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'dbFieldName'=>'department_id', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'Department', 'field'=>'dept_id', 'multipleValue'=>true)),
            'phone' => array('Label'=>'Phone', 'Style'=>TEXTFIELD, 'dbFieldName'=>'phone', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'maxlength'=>10),
            'profileImage' => array('Label'=>'Profile Image', 'Style'=>TEXTFIELD, 'dbFieldName'=>'profile_image', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'userTypeId' => array('Label'=>'Type', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERTYPESQL, 'dbFieldName'=>'user_type_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'invalidLoginAttempts' => array('Label'=>'Invalid Login Attempts', 'Style'=>TEXTFIELD, 'dbFieldName'=>'invalid_login_attempts', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'entriesPerPage' => array('Label'=>'Entries Per Page', 'Style'=>OPTIONS, 'dbFieldName'=>'entries_per_page', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'timezone' => array('Label'=>'Timezone', 'Style'=>OPTIONS, 'dbFieldName'=>'timezone', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'externalId' => array('Label'=>'User ID', 'Style'=>TEXTFIELD, 'dbFieldName'=>'external_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isActive' => array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$ACTIVESTATUS, 'Required'=>REQUIRED, 'dbFieldName'=>'is_active', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'tagId' => array('Label'=>'Tag', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(UserController::$TAGSQL, 'organization_id'), 'dbFieldName'=>'tag_id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Tag', 'field'=>'t_id')),
            'tagStatus' => array('Label'=>'Tag Status', 'Style'=>TEXTFIELD, 'dbFieldName'=>'tag_status', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'isDeleted' => array('Label'=>'Is Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>DATE, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>DATE, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        $orderByIndex = (($this->hasEditPermission)?1:0);
        return array(
            'name'=>'Users',
            'showInNav'=>true,
            'bulkAction'=>true,
            'uploadOption'=>true,
            'showDeleted'=>false,
            'inlineEditing'=>true,
            'orderByIndex'=>$orderByIndex,
            'orderByColumn'=>'last_name',
            'order'=>'asc',
            'useSqlForCount'=>true
        );
    }

    public function getAdditionalFilter() {
        return 'Include Inactive? ';
    }

    public function getTopFilters() {
        $userRoleIds = $this->getUserRoleIdsList();
        return array(
            'organization_id'=>array('Label'=>'Organization', 'dbFieldName'=>'uod.organization_id', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDepartment(\'organization_id\', \'department_id\');'),
            'department_id'=>array('Label'=>'Department', 'dbFieldName'=>'uod.department_id', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'Enabled'=>false),
            'role_id'=>array('Label'=>'Role', 'dbFieldName'=>'ur.role_id', 'Style'=>OPTIONS, 'sql'=>BaseController::getSqlWithSuffix(BaseController::$ROLESQL, $userRoleIds), 'Multiple'=>true),
            'user_type_id'=>array('Label'=>'User Type', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERTYPESQL, 'Multiple'=>true),
            'is_active'=>array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$ACTIVESTATUS),
        );
    }

    public function getBulkActionOptions() {
        $userRoleIds = $this->getUserRoleIdsList();
        return array(
            'welcome_email'=>array('Label'=>'Resend Welcome Email', 'function'=>'getBulkActionSubmitButtonHtml', 'checkRole'=>false),
            'reset_password'=>array('Label'=>'Reset Password Email', 'function'=>'getBulkActionSubmitButtonHtml', 'checkRole'=>false),
            'update_status'=>array('Label'=>'Update Status', 'data'=>BaseController::$ACTIVESTATUS, 'function'=>'getStatusOptionHtml', 'checkRole'=>false),
            'update_unassign_tag'=>array('Label'=>'Unassign Tag', 'function'=>'getUnassignTagHtml', 'checkRole'=>false),
            'update_user_role'=>array('Label'=>'Update Role', 'sql'=>BaseController::getSqlWithSuffix(BaseController::$ROLESQL, $userRoleIds), 'function'=>'getUserRoleOptionHtml', 'checkRole'=>false),
            'update_user_type'=>array('Label'=>'Update User Type', 'sql'=>BaseController::$USERTYPESQL, 'function'=>'getUserTypeOptionHtml', 'checkRole'=>false)
        );
    }

    public function saveUserOrganizationDepartment($userId, $params) {
        $criteria = array('user_id'=>$userId, 'organization_id'=>$params['organizationId']);

        if (isset($params['departmentId']) && $params['departmentId'] > 0) {
            $criteria['department_id'] = $params['departmentId'];
        }

        $userOrgDeptobject = new UserOrganizationDepartment();
        $userOrganizationDepartment = $userOrgDeptobject->find($criteria, UserOrganizationDepartment::$tableName, UserOrganizationDepartment::$fieldMap);
        if ($userOrganizationDepartment) {
            return $userOrganizationDepartment[0]->id;
        }
        $userOrganizationDepartment = UserOrganizationDepartment::get(-1);
        $userOrganizationDepartment->userId = $userId;
        $userOrganizationDepartment->organizationId = $params['organizationId'];
        $userOrganizationDepartment->departmentId = $params['departmentId'];
        $res = $userOrganizationDepartment->save();
        $this->createAdminEntry($userOrganizationDepartment->id, 'BULK_UPLOAD', $userOrganizationDepartment::class, null, $userOrganizationDepartment);
        if ($res) {
            return $userOrganizationDepartment->id;
        }
        return null;
    }

    public function deleteUserOrganizationDepartmentRole($ids) {
        foreach ($ids as $id) {
            $userRole = new UserRole();
            $userRoleEntity = $userRole->find(array('user_organization_department_id'=>$id), UserRole::$tableName, UserRole::$fieldMap);
            if ($userRoleEntity) {
                $userRoleEntity = $userRoleEntity[0];
                $userRoleEntity->delete();
            }
            $userOrganizationDepartment = UserOrganizationDepartment::get($id);
            $userOrganizationDepartment->delete();
        }
    }

    public function sendWelcomeEmail($user) {
        $welcomeEmail = Util::sendUserWelcomeEmail($user);
    }

    public function sendResetPasswordEmail($user) {
        $welcomeEmail = Util::sendForgotPasswordEmail($user);
    }

    public function saveUserRole($userOrganizationDepartmentId, $roleId) {
        $userRole = UserRole::find(array('user_organization_department_id'=>$userOrganizationDepartmentId), UserRole::$tableName, UserRole::$fieldMap);
        if ($userRole) {
            $userRole = $userRole[0];
            if ($userRole->roleId != $roleId) {
                $userRole->delete();
            } else {
                return;
            }
        }
        $userRole = UserRole::get(-1);
        $userRole->userOrganizationDepartmentId = $userOrganizationDepartmentId;
        $userRole->roleId = $roleId;
        $res = $userRole->save();
        $this->createAdminEntry($userRole->id, 'BULK_UPLOAD', $userRole::class, null, $userRole);
    }

    public function saveUserTag($userId, $tagId) {
        $tags = Tag::find(array('user_id'=>$userId), Tag::$tableName, Tag::$fieldMap);
        if ($tags) {
            foreach ($tags as $tag) {
                if ($tag->id != $tagId) {
                    $oldEntity = unserialize(serialize($tag));
                    $oldEntity = $oldEntity->toJSON($oldEntity);
                    $tag->userId = "";
                    $tag->assignedDate = null;
                    $tag->save();
                    $this->createAdminEntry($tag->id, 'POST', $tag::class, $oldEntity, $tag);
                }
            }
        }
        if (!empty($tagId)) {
            $tagEntity = Tag::get($tagId);
            $tagEntity->userId = $userId;
            $tagEntity->assignedDate = gmdate('Y-m-d H:i:s');
            $tagEntity->save();
            $this->createAdminEntry($tagEntity->id, 'POST', $tagEntity::class, null, $tagEntity);
        }
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false) {
        $this->hasEditPermission = $editPermission;
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $otherData = $entity->getOrganizationDepartmentRoleData();
        $topOptions = $this->getTopOptions();
        $lastDispenserUsed = DispenserTagActivity::getLastDispenserUsedByUser($id);
        $lastDispenseEvent = DispenserTagActivity::getLastDispenseEvent("", array($id));
        include VIEW.'listEntityUser.php';
    }

    public function editEntity($id, $type) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $otherData = array();
        if ($id > 0) {
            $otherData = $entity->getOrganizationDepartmentRoleData();
        }
        if (!empty($otherData['roleId'])) {
            $roleEntity = Role::find(array('role'=>explode(",", $otherData['roleId'])[0]), Role::$tableName, Role::$fieldMap);
            if ($roleEntity) {
                $setUserRoleId = $roleEntity[0]->id;
            }
        }
        $topOptions = $this->getTopOptions();
        include VIEW.'editEntityUser.php';
    }

    public function saveEntity($id, $type, $params, $files) {
        try {
            if (!empty($params['updateAction'])) {
                $this->handleUpdateAction($params);
            } else if (!empty($params['bulkUpload'])) {
                $this->handleBulkUpload($params, $files);
            } else {
                $validation = new Validation();
                $tableName = $this->getTableName();
                $ignoreFields = array(SAVE, 'roleId', 'organizationId', 'departmentId');
                $method = 'POST';
                if ($id >= 1) {
                    $method = 'PUT';
                }
                $columns = $this->getColumnSpecs();
                $formValidation = $this->validateForm($params, $columns, $tableName);
                $response = new Response;
                if (!$formValidation['error']) {
                    $className = $this->getModel();
                    $object = new $className();
                    $entity = $object->get($id);
                    $oldValue = $entity->toJSON($entity);
                    $userStatus = $entity->isActive;

                    foreach ($params as $attribute=>$value) {
                        if (!in_array($attribute, $ignoreFields) && property_exists($entity, $attribute)) {
                            $entity->$attribute = $value;
                        }
                    }
                    if ($userStatus != $entity->isActive && $entity->isActive) {
                        $entity->invalidLoginAttempts = 0;
                    }
                    if (empty($entity->userTypeId)) {
                        $entity->userTypeId = 1;
                    }
                    $entity = $this->updateEntityDates($entity);
                    $res = $entity->save();
                    if (!empty($entity->id)) {
                        if (!empty($params['organizationId'])) {
                            $uodUpdateIds = array();
                            $userOrganizationDepartmentIdList = array();
                            $uodObject = new UserOrganizationDepartment();
                            $entityList = $uodObject->find(array('user_id'=>$entity->id), UserOrganizationDepartment::$tableName, UserOrganizationDepartment::$fieldMap);
                            if ($entityList) {
                                foreach ($entityList as $uodEntity) {
                                    $userOrganizationDepartmentIdList[] = $uodEntity->id;
                                }
                            }
                            for ($i=0; $i<count($params['organizationId']); $i++) {
                                $userOrganizationDepartmentId = $this->saveUserOrganizationDepartment($entity->id, array('organizationId'=>$params['organizationId'][$i], 'departmentId'=>$params['departmentId'][$i]));
                                $uodUpdateIds[] = $userOrganizationDepartmentId;
                                $this->saveUserRole($userOrganizationDepartmentId, $params['roleId']);
                            }
                            $arrayDiff = array_diff($userOrganizationDepartmentIdList, $uodUpdateIds);
                            if (!empty($arrayDiff)) {
                                $this->deleteUserOrganizationDepartmentRole($arrayDiff);
                            }
                        }

                        if (!empty($params['tagId'])) {
                            $this->saveUserTag($entity->id, $params['tagId']);
                        } else {
                            $this->saveUserTag($entity->id, 0);
                        }
                    }

                    if ($res === true) {
                        $this->createAdminEntry($id, $method, $className, $oldValue, $entity);
                        if (!empty($params['sendEmail']) && !empty($entity->email)) {
                            $this->sendWelcomeEmail($entity);
                        }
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
            }
        } catch (Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "ERROR : ".$e->getMessage();
            echo json_encode($response);
        }
    }

    public function savePassword($id, $params) {
        try {
            if ($id == $_SESSION['user']->id) {
                $response = new Response;
                $cpassword = $params['cpassword'];
                $password = $params['password'];
                $cfpassword = $params['cfpassword'];

                $error = false;
                $errorMesages = array();
                $validation = new Validation();

                if (!$validation->validateEmpty($cpassword)) {
                    $errorMesages['cpasswordErr'] = $validation->getSiteMessage('errorPassword');
                    $error = true;
                }
                if (!$validation->validatePassword($password)) {
                    $errorMesages['passwordErr'] = $validation->getSiteMessage('errorPassword');
                    $error = true;
                }
                if (!$validation->validatePassword($cfpassword)) {
                    $errorMesages['cfpasswordErr'] = $validation->getSiteMessage('errorPassword');
                    $error = true;
                }
                if (!$error && $password != $cfpassword) {
                    $errorMesages['cfpasswordErr'] = $validation->getSiteMessage('errorConfirmPassword');
                    $error = true;
                }

                if (!$error) {
                    $className = $this->getModel();
                    $object = new $className();
                    $entity = $object->get($id);
                    if($entity->verifyPassword($cpassword)) {
                        $entity->changePassword($password);
                        $response->code = 0;
                        $response->message = "Congratulations! Your password has been updated successfully.";
                    } else {
                        $response->code = 1;
                        $response->message = "Invalid Current Password.";
                    }
                } else {
                    $response->code = 1;
                    $response->message = $errorMesages;
                }
            } else {
                $response->code = 1;
                $response->message = "ERROR : You are not authorized to change password for this user.";
            }
            echo json_encode($response);
        } catch(Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "ERROR : ".$e->getMessage();
            echo json_encode($response);
        }
    }

    public function changePassword($id, $type) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        if ($id == -1) {
            $entity->id = -1;
        }
        include VIEW.'changePasswordView.php';
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $this->hasEditPermission = $editPermission;
        if (isset($params['organizationId'])) {
            $UserOptions = array();
            $organizationIdList = "";
            if (!empty($params['organizationId'])) {
                $organizationIdList = $params['organizationId'];
            } else {
                $organizationIdList = implode(",", $_SESSION['organizationIdList']);
            }
            $UserOptions = User::getUsersByOrganization($organizationIdList);
            $UserOptions = array_flip($UserOptions);
            $response = array('success'=>1, 'data'=>$UserOptions);
            echo json_encode($response);
        } else if (isset($params['inlineEdit'])) {
            if (!empty($params['userId'])) {
                $organizationId = null;
                $userOrgDeptobject = new UserOrganizationDepartment();
                $userOrganizationDepartment = $userOrgDeptobject->find(array('user_id'=>$params['userId']), UserOrganizationDepartment::$tableName, UserOrganizationDepartment::$fieldMap);
                if ($userOrganizationDepartment) {
                    $organizationId = $userOrganizationDepartment[0]->organizationId;
                }
                $tagListSql = "SELECT * FROM (";
                $tagListSql .= BaseController::getFilteredSqlForOrganization(UserController::$TAGSQL, 'organization_id', $organizationId);
                $tagListSql .= ' union select `id` as value, `name` as name from tag where user_id='.$params['userId'].' and is_active=1';
                $tagListSql .= ") AS tags ORDER BY name ASC";
            } else {
                $tagListSql = BaseController::getFilteredSqlForOrganization(UserController::$TAGSQL, 'organization_id')." ORDER BY name ASC";
            }
            $tagList = RenderUtil::getOptionData($tagListSql);
            $optionsHtml = '<option value=""></option>';
            foreach ($tagList as $key=>$value) {
                $selected = "";
                if ($key == $params['tagId']) {
                    $selected = "selected";
                }
                $optionsHtml .= '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
            }
            $response = array('success'=>1, 'data'=>$optionsHtml);
            echo json_encode($response);
        } else if (isset($params['changesUserTag']) && $params['changesUserTag']) {
            $this->saveUserTag($params['userId'], $params['tagId']);
            $response = array('success'=>1);
            echo json_encode($response);
        } else {
            parent::showList($type, $editPermission, $deletePermission, $ajax, $params);
        }
    }

    private function handleBulkUpload($params, $files) {
        $organizationId = $params['uploadOrganizationId'];
        $departmentId = (!empty($params['uploadDepartmentId'])?$params['uploadDepartmentId']:-1);
        $sendEmail = false;
        if (!empty($params['sendEmail'])) {
            $sendEmail = true;
        }
        $errorMsg = "";
        if ($files['uploadFile']['error'] == 0) {
            $tmpName = $files['uploadFile']['tmp_name'];
            if (($handle = fopen($tmpName, 'r')) !== FALSE) {
                $inc = 0;
                while (($data = fgetcsv($handle)) !== FALSE) {
                    $sendWelcomeEmail = $sendEmail;
                    if (empty($data[2])) {
                        $sendWelcomeEmail = false;
                    }
                    $lineNo = $inc+1;
                    $error = false;
                    $data = array_map('trim', $data);
                    $roleId = 0;
                    if ($inc == 0) {
                        $header = $data;
                    } else {
                        $role = Role::find(array('role'=>$data[3]), Role::$tableName, Role::$fieldMap);
                        if (empty($data[3]) || (!empty($data[3]) && !$role)) {
                            $error = true;
                            $errorMsg .= 'Role ';
                        } else if ($role) {
                            $roleId = $role[0]->id;
                        }
                        if (!$error) {
                            $oldEntity = null;
                            $entity = $this->getUserObject($data[2]);
                            if ($entity->id > 0) {
                                $oldEntity = unserialize(serialize($entity));
                                $oldEntity = $oldEntity->toJSON($oldEntity);
                            }
                            $entity->firstName = $data[0];
                            $entity->lastName = $data[1];
                            if (!empty($data[4])) {
                                $userTypeEntity = $this->getUserTypeObject($data[4]);
                                $entity->userTypeId = $userTypeEntity->id;
                            }
                            $entity->description = $data[5];
                            $entity->phone = $data[6];
                            $entity->isActive = (strtolower($data[7]) == 'active')?1:0;
                            $entity = $this->updateEntityDates($entity);
                            $res = $entity->save();
                            $this->createAdminEntry($entity->id, 'BULK_UPLOAD', $this->getModel(), $oldEntity, $entity);
                            $userOrganizationDepartmentId = $this->saveUserOrganizationDepartment($entity->id, array('organizationId'=>$organizationId, 'departmentId'=>$departmentId));
                            $this->saveUserRole($userOrganizationDepartmentId, $roleId);
                            if (!empty($data[8])) {
                                $tags = Tag::find(array('ble_badge'=>$data[8]), Tag::$tableName, Tag::$fieldMap);
                                if ($tags) {
                                    $tag = $tags[0];
                                    $this->saveUserTag($entity->id, $tag->id);
                                }
                            }
                            if ($sendWelcomeEmail) {
                                $this->sendWelcomeEmail($entity);
                            }
                        } else {
                            $errorMsg .= 'not found - line '.$lineNo.'<br>';
                        }
                    }
                    $inc++;
                }
            }
        }
        $response = new Response;
        if (!empty($errorMsg)) {
            $response->code = 1;
            $response->message = $errorMsg;
        } else {
            $response->code = 0;
            $response->message = "SUCCESS";
        }
        echo json_encode($response);
    }


    private function getUserObject($email) {
        $object = new User();
        if (empty($email)) {
            $entity = $object->get(-1);
            $entity->email = "";
            $entity->password = "password";
        } else {
            $entity = $object->find(array('email'=>$email), User::$tableName, User::$fieldMap);
            if (!$entity) {
                $entity = $object->get(-1);
                $entity->email = $email;
                $entity->password = "password";
            } else if (!empty($entity[0])) {
                $entity = $entity[0];
            }
        }
        return $entity;
    }

    private function getUserTypeObject($name) {
        $userType = new UserType();
        $entity = $userType->find(array('name'=>$name), UserType::$tableName, UserType::$fieldMap);
        if (!$entity) {
            $entity = $userType->get(-1);
            $entity->name = $name;
            $res = $entity->save();
        } else {
            $entity = $entity[0];
        }
        return $entity;
    }

    protected function updateStatus($listValues, $conditionalField, $updateFields) {
        return User::updateByField($listValues, $conditionalField, $updateFields);
    }

    protected function sendBulkEmail($listValues, $conditionalField, $updateFields) {
        $className = $this->getModel();
        $object = new $className();
        $idsList = explode(",", $listValues);
        foreach ($idsList as $userId) {
            $entity = $object->get($userId);
            if ($updateFields['emailType'] == 'welcome_email') {
                $this->sendWelcomeEmail($entity);
            } else if ($updateFields['emailType'] == 'reset_password') {
                $this->sendResetPasswordEmail($entity);
            }
        }
        return true;
    }

    protected function unassignTag($listValues, $conditionalField, $updateFields) {
        $idsList = explode(",", $listValues);
        foreach ($idsList as $userId) {
            $this->saveUserTag($userId, 0);
        }
        return true;
    }

    protected function updateUserRole($listValues, $conditionalField, $updateFields) {
        return User::updateUserRole($listValues, $updateFields['update_user_role']);
    }

    protected function updateUserType($listValues, $conditionalField, $updateFields) {
        return User::updateUserType($listValues, $updateFields['update_user_type']);
    }

    protected function getUserRoleIdsList() {
        $userRole = $this->getUserRole();
        $userRoleIds = BaseController::$ROLEPERMISSIONARRAY[$userRole];
        /*if ($userRole>3 && !in_array('End-User Logins', $_SESSION['moduleAccess'])) {
            $userRoleIds = str_replace(',6', '', $userRoleIds);
        }*/
        return $userRoleIds;
    }
}
