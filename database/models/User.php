<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'BaseModel.php';
include_once DB_MODEL.'Role.php';
include_once DB_MODEL.'Permission.php';
include_once DB_MODEL.'Organization.php';
include_once DB_MODEL.'ModuleAccess.php';


class User extends BaseModel {

    public static $tableName = 'user';
    public static $fieldMap = array('id'=>'id', 'email'=>'email', 'password'=>'password', 'firstName'=>'first_name', 'lastName'=>'last_name',
        'description'=>'description', 'phone'=>'phone', 'profileImage'=>'profile_image', 'userTypeId'=>'user_type_id', 'invalidLoginAttempts'=>'invalid_login_attempts',
        'entriesPerPage'=>'entries_per_page', 'timezone'=>'timezone', 'isDeleted'=>'is_deleted', 'isActive'=>'is_active', 'externalId'=>'external_id',
        'lastLogin'=>'last_login', 'offlineDispenserNotification'=>'offline_dispenser_notification',
        'liquidBatteryNotification'=>'liquid_battery_notification', 'tagExpiryNotification'=>'tag_expiry_notification',
        'createdAt'=>'created_at', 'createdBy'=>'created_by', 'modifiedAt'=>'modified_at', 'modifiedBy'=>'modified_by');
    public static $searchFields = "`first_name`, `last_name`";

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $email
    **/
    var $email;
    /**
    *@var $password
    **/
    var $password;
    /**
    *@var $firstName
    **/
    var $firstName;
    /**
    *@var $lastName
    **/
    var $lastName;
    /**
    *@var $description
    **/
    var $description;
    /**
    *@var $phone
    **/
    var $phone;
    /**
    *@var $profileImage
    **/
    var $profileImage;
    /**
    *@var $userTypeId
    **/
    var $userTypeId;
    /**
    *@var $invalidLoginAttempts
    **/
    var $invalidLoginAttempts;
    /**
    *@var $entriesPerPage
    **/
    var $entriesPerPage;
    /**
    *@var $timezone
    **/
    var $timezone;
    /**
    *@var $isDeleted
    **/
    var $isDeleted;
    /**
    *@var $isActive
    **/
    var $isActive;
    /**
    *@var $externalId
    **/
    var $externalId;
    /**
    *@var $lastLogin
    **/
    var $lastLogin;
    /**
    *@var $offlineDispenserNotification
    **/
    var $offlineDispenserNotification;
    /**
    *@var $liquidBatteryNotification
    **/
    var $liquidBatteryNotification;
    /**
    *@var $tagExpiryNotification
    **/
    var $tagExpiryNotification;
    /**
    *@var $createdAt
    **/
    var $createdAt;
    /**
    *@var $createdBy
    **/
    var $createdBy;
    /**
    *@var $modifiedAt
    **/
    var $modifiedAt;
    /**
    *@var $modifiedBy
    **/
    var $modifiedBy;

    public function __construct($values = array()) {
        foreach ($values as $k => $v) {
            $this->$k = $v;
        }
        return $this;
    }

    public static function getTableName() {
        return self::$tableName;
    }

    public static function getSearchFields() {
        return self::$searchFields;
    }

    public static function getFieldMap() {
        return self::$fieldMap;
    }

    /**
     * Strictly for internal use. This method returns password as is.
     */
    private function getUserInternal() {
        if (!isset($this->id) && ($this->id <= 0)) {
            return new User; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        $sql = "select * from user where id=".$this->id;
        $res = DbUtil::getSelectResult($conn, $sql);
        $row = null;
        if ($res) {
            $row = $res->fetch_assoc();
            $values = self::dbToObject($row, self::$fieldMap);
            //return an user with these values
            $user = new User($values);
            return $user;
        } //end if $row
        return null;
    }

    /**
     *initializes an user object
     *validates that all necessary field values are provided
     *@param $id integer the user id; pass an id <0 to get an empty user object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['email']) && isset($values['password']) && isset($values['userTypeId']) && isset($values['isDeleted'])) {
                $user = new User($values);
                unset($user->password);
                return $user;
            } //end if all required values are set
        } //end if $values is an array
        if (empty($id) || (isset($id) && $id < 0)) {
            return new User; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT u.id, u.email, '' as `password`, u.phone, u.first_name, u.last_name, u.description, ";
            $sql .= "CASE WHEN u.is_deleted=0 THEN 'NO' WHEN u.is_deleted=1 THEN 'YES' END AS is_deleted, ";
            $sql .= "CASE WHEN u.is_active=0 THEN 'Inactive' WHEN u.is_active=1 THEN 'Active' END AS is_active, u.external_id, u.created_at, ";
            $sql .= "CONCAT(c.first_name, ' ', c.last_name) as created_by, u.modified_at, CONCAT(m.first_name, ' ', m.last_name) as modified_by, ";
            $sql .= "u.profile_image, ut.name as user_type_id, u.invalid_login_attempts, u.entries_per_page, u.timezone, u.last_login, ";
            $sql .= "u.offline_dispenser_notification, u.liquid_battery_notification, u.tag_expiry_notification ";
            $sql .= "from ".self::$tableName." u ";
            $sql .= "LEFT JOIN user c ON c.id = u.created_by ";
            $sql .= "LEFT JOIN user m ON m.id = u.modified_by ";
            $sql .= "LEFT JOIN user_type ut ON ut.id = u.user_type_id ";
            $sql .= "LEFT JOIN user_organization_department uod on uod.user_id=u.id ";
            $sql .= "LEFT JOIN organization o on o.id=uod.organization_id ";
            $sql .= "LEFT JOIN department d on d.id=uod.department_id ";
            $sql .= "LEFT JOIN user_role ur on ur.user_organization_department_id=uod.id ";
            $sql .= "LEFT JOIN role r on r.id=ur.role_id ";
            $sql .= "WHERE u.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $row = null;
        if ($res) {
            $row = $res->fetch_assoc();
            $values = self::dbToObject($row, self::$fieldMap);
            //return an user with these values
            $user = new User($values);
            unset($user->password);
            return $user;
        } //end if $row
        return null;
    }

    /**
     *returns the user
     */
    public static function getUser($full=false) {
        $user = array();
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT u.id, u.email, '' as `password`, u.phone, u.first_name, u.last_name, u.description, ";
            $sql .= "CASE WHEN u.is_deleted=0 THEN 'NO' WHEN u.is_deleted=1 THEN 'YES' END AS is_deleted, ";
            $sql .= "CASE WHEN u.is_active=0 THEN 'Inactive' WHEN u.is_active=1 THEN 'Active' END AS is_active, u.created_at, ";
            $sql .= "CONCAT(c.first_name, ' ', c.last_name) as created_by, u.modified_at, CONCAT(m.first_name, ' ', m.last_name) as modified_by, ";
            $sql .= "u.profile_image, ut.name as user_type_id, u.invalid_login_attempts, u.entries_per_page, u.timezone, ";
            $sql .= "u.offline_dispenser_notification, u.liquid_battery_notification, u.tag_expiry_notification ";
            $sql .= "from ".self::$tableName." u ";
            $sql .= "LEFT JOIN user c ON c.id = u.created_by ";
            $sql .= "LEFT JOIN user m ON m.id = u.modified_by ";
            $sql .= "LEFT JOIN user_type ut ON ut.id = u.user_type_id ";
            $sql .= "ORDER BY u.id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new User);
    }

    /**
     *returns the user
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT u.id, u.email, '' as `password`, u.phone, u.first_name, u.last_name, u.description, ";
            $sql .= "CASE WHEN u.is_deleted=0 THEN 'NO' WHEN u.is_deleted=1 THEN 'YES' END AS is_deleted, ";
            $sql .= "CASE WHEN u.is_active=0 THEN 'Inactive' WHEN u.is_active=1 THEN 'Active' END AS is_active, u.created_at, ";
            $sql .= "CONCAT(c.first_name, ' ', c.last_name) as created_by, u.modified_at, CONCAT(m.first_name, ' ', m.last_name) as modified_by, ";
            $sql .= "u.profile_image, ut.name as user_type_id, u.invalid_login_attempts, u.entries_per_page, u.timezone, ";
            $sql .= "u.offline_dispenser_notification, u.liquid_battery_notification, u.tag_expiry_notification ";
            $sql .= "from ".self::$tableName." u ";
            $sql .= "LEFT JOIN user c ON c.id = u.created_by ";
            $sql .= "LEFT JOIN user m ON m.id = u.modified_by ";
            $sql .= "LEFT JOIN user_type ut ON ut.id = u.user_type_id";
            $sql .= "ORDER BY u.id DESC";
        } else {
            $sql = "SELECT u.id, u.email, '' as `password`, u.phone, u.first_name, u.last_name, u.description, ";
            $sql .= "CASE WHEN u.is_deleted=0 THEN 'NO' WHEN u.is_deleted=1 THEN 'YES' END AS is_deleted, ";
            $sql .= "CASE WHEN u.is_active=0 THEN 'Inactive' WHEN u.is_active=1 THEN 'Active' END AS is_active, u.created_at, ";
            $sql .= "CONCAT(c.first_name, ' ', c.last_name) as created_by, u.modified_at, CONCAT(m.first_name, ' ', m.last_name) as modified_by, ";
            $sql .= "u.profile_image, ut.name as user_type_id, u.invalid_login_attempts, u.entries_per_page, u.timezone, ";
            $sql .= "u.offline_dispenser_notification, u.liquid_battery_notification, u.tag_expiry_notification ";
            $sql .= "from ".self::$tableName." u ";
            $sql .= "LEFT JOIN user c ON c.id = u.created_by ";
            $sql .= "LEFT JOIN user m ON m.id = u.modified_by ";
            $sql .= "LEFT JOIN user_type ut ON ut.id = u.user_type_id";
            $sql .= "ORDER BY u.id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new User);
    }

    /**
     *returns the user for given name
     *@param $email string the email
     */

    public static function getUserByEmail($email, $full=false) {
        $email = trim($email);
        if (!isset($email) || empty($email)) {
            throw new Exception("email is required to find User by email!\n");
        }
        $conn = DbUtil::connect();

        if ($full) {
            $sql = "SELECT u.id, u.email, u.password, u.phone, u.first_name, u.last_name, u.description,";
            $sql .= " CASE WHEN u.is_deleted=0 THEN 'NO' WHEN u.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CASE WHEN u.is_active=0 THEN 'Inactive' WHEN u.is_active=1 THEN 'Active' END AS is_active,";
            $sql .= " u.created_at, CONCAT(c.first_name, ' ', c.last_name) as created_by,";
            $sql .= " u.modified_at, CONCAT(m.first_name, ' ', m.last_name) as modified_by";
            $sql .= " from ".self::$tableName." u ";
            $sql .= " LEFT JOIN user c ON c.id = u.created_by";
            $sql .= " LEFT JOIN user m ON m.id = u.modified_by";
            $sql .= " WHERE u.email='".$email."' and u.is_deleted = 0\n";
        } else {
            $sql = "select * from ".self::$tableName." WHERE email='".$email."' and is_deleted = 0\n";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        $user = parent::renderResultSet($res, self::$fieldMap, new User);
        if ($user !== false && !empty($user)) {
            return $user[0];
        }
        return false;
    }

    /**
     * Used to get user by token
     */
    public static function getUserByToken($token=null) {
        if ($token != null) {
            $conn = DbUtil::connect();
            $sql = "SELECT * FROM ".self::$tableName." where id in ";
            $sql .= "(SELECT user_id FROM authentication WHERE auth_token='".$token."'";
            $sql .= " and expired_at>'".gmdate('Y-m-d H:i:s')."')\n";
            $res = DbUtil::getSelectResult($conn, $sql);
            $user = parent::renderResultSet($res, self::$fieldMap, new User);
            if ($user !== false && !empty($user)) {
                return $user[0];
            }
        }
        return false;
    }

    /**
     * Used to get user by reset password token
     */
    public static function getUserByResetToken($token=null) {
        if ($token != null) {
            $conn = DbUtil::connect();
            $sql = "SELECT * FROM ".self::$tableName." where id in ";
            $sql .= "(SELECT user_id FROM reset_password WHERE token='".$token."')\n";
            $res = DbUtil::getSelectResult($conn, $sql);
            $user = parent::renderResultSet($res, self::$fieldMap, new User);
            if ($user !== false && !empty($user)) {
                return $user[0];
            }
        }
        return false;
    }

    /**
     *returns true if the same email already exists, false otherwise
     *@param $email
     */
    public static function isDuplicateEmail($email) {
        if (empty($email)) {
            return false;
        }
        $conn = DbUtil::connect();
        $sql = "SELECT count(*) as total FROM ".self::$tableName." WHERE email='".$email."'\n";
        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res) {
            $row = $res->fetch_assoc();
            if ($row['total'] > 0) {
                return true;
            }
        }
        return false;
    }

    private function isJustLoginCall() {
        $user = $this->get($this->id);
        if ($user->lastLogin == $this->lastLogin) {
            return false;
        }
        return true;
    }

    /**
     * Used to change password
     * @param $password string
     */
    public function changePassword($password) {
        if (!isset($password) || empty($password)) {
            throw new Exception("password is required!\n");
        }
        if ($this->id > 0) {
            $sql = "update ".$this->getTableName()." set password='".md5($password)."'\n";
            $sql .= "where id=".$this->id."\n";
            $conn = DbUtil::connect();
            $res = DbUtil::insertRecord($conn, $sql);
            mysqli_close($conn);
        } else {
            throw new Exception("Invalid user data for change of password!!");
        }
    }

    /**
     *updates/insert the user in the database with the member variable values
     * Note: that password will not be updated but will be saved. use changePassword()
     * for change of password.
     *@throws Exception if required fields are not populated
     */
    public function save() {
        //will we insert or update
        $insert = true;
        if ($this->id > 0) {
            $insert = false;
        }

        $conn = DbUtil::connect();
        //check if the user already exists
        $existing = self::isDuplicateEmail($this->email);
        $isLoginCall = self::isJustLoginCall($this->lastLogin);
        if ($existing) {
            $insert = false;
        }

        if ($insert) {
            $sql = "insert into ".$this->getTableName()." (`email`, `first_name`, `last_name`, `description`, `phone`, `profile_image`, `user_type_id`, ";
            $sql .= "`invalid_login_attempts`, `entries_per_page`, `timezone`, `is_deleted`, `is_active`, `external_id`, `created_at`, `created_by`)\n";
            $sql .= "values ('".$this->email."', '".mysqli_real_escape_string($conn, $this->firstName)."', '".mysqli_real_escape_string($conn, $this->lastName)."', '".mysqli_real_escape_string($conn, $this->description)."', '".$this->phone."', '".$this->profileImage."', ".$this->userTypeId.", 0, 10, '".$this->timezone."', 0, ".$this->isActive.", '".$this->externalId."', '".gmdate('Y-m-d H:i:s')."', ".$this->createdBy.")\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql .= "email='".$this->email."', first_name='".mysqli_real_escape_string($conn, $this->firstName)."', ";
                $sql .= "last_name='".mysqli_real_escape_string($conn, $this->lastName)."', ";
                $sql .= "description='".mysqli_real_escape_string($conn, $this->description)."', phone='".$this->phone."', profile_image='".$this->profileImage."', ";
                $sql .= "user_type_id=".$this->userTypeId.", entries_per_page=".$this->entriesPerPage.", timezone='".$this->timezone."', ";
                $sql .= "is_deleted=".$this->isDeleted.", is_active=".$this->isActive.", external_id='".$this->externalId."'";
                if (isset($this->offlineDispenserNotification)) {
                    $sql .= ", offline_dispenser_notification=".$this->offlineDispenserNotification;
                }
                if (isset($this->liquidBatteryNotification)) {
                    $sql .= ", liquid_battery_notification=".$this->liquidBatteryNotification;
                }
                if (isset($this->tagExpiryNotification)) {
                    $sql .= ", tag_expiry_notification=".$this->tagExpiryNotification;
                }
                if ($isLoginCall) {
                    $sql .= ", last_login='".$this->lastLogin."'";
                } else if (!empty($this->modifiedBy)) {
                    $sql .= ", modified_at='".gmdate('Y-m-d H:i:s')."', modified_by=".$this->modifiedBy;
                }
                if (isset($this->invalidLoginAttempts)) {
                    $sql .= ", invalid_login_attempts=".$this->invalidLoginAttempts;
                }
                $sql .= " where id=".$this->id."\n";
            } else if ($existing) {
                return 'Provided email exists in the system.';
            } else {
                return 'Failed to perform User operation, please verify your input.';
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

    // -- Authentication section start --
    /**
     * Used to verify if stored password is same as supplied password
     */
    public function verifyPassword($password) {
        $user = $this->getUserInternal();
        if (md5($password) == $user->password) {
            return true;
        } else {
            return false;
        }
    }

    public static function randomPassword() {
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 8; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string
    }

    public function manageToken($ipAddress) {
        $res = $this->verifyToken();
        if ($res == 0) {
            $res = $this->extendTokenExpiry();
        } else if($res == 1) {
            $res = $this->generateToken($ipAddress);
        } else if ($res == 2) {
            $res = $this->generateToken($ipAddress);
            //$this->deleteToken($deviceId);
        }
        return $res;
    }

    public function verifyToken($deviceId=null) {
        $conn = DbUtil::connect();
        $sql = "SELECT * FROM authentication WHERE user_id='".$this->id."'\n";
        $res = DbUtil::getSelectResult($conn, $sql);
        $response = 1;
        if ($res) {
            if (mysqli_num_rows($res) > 0) {
                while ($row = $res->fetch_assoc()) {
                    if ($row['expired_at'] < gmdate('Y-m-d H:i:s')) {
                        $response = 2;
                    } else {
                        $response = 0;
                    }
                }
            }
        }
        return $response;
    }

    public function generateToken($ipAddress) {
        $response = 1;
        $this->invalidateToken();

        $loginTime = time();
        $authToken = md5($this->id.$loginTime);
        $generatedAt = gmdate('Y-m-d H:i:s');
        $expiredAt = gmdate("Y-m-d H:i:s", strtotime('+24 hour'));
        $refreshToken = md5($authToken.$loginTime);

        $conn = DbUtil::connect();
        $sql = "INSERT into authentication set user_id=".$this->id.", auth_token='".$authToken."', created_at='".$generatedAt."', created_from='".$ipAddress."', expired_at='".$expiredAt."', refresh_token='".$refreshToken."';";
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res) {
            $response = 0;
        }
        mysqli_close($conn);
        return $response;
    }

    public function deleteToken() {
        $response = 1;
        $conn = DbUtil::connect();
        $sql = "DELETE FROM authentication WHERE user_id='".$this->id."'\n";
        $res = DbUtil::deleteRecord($conn, $sql);

        if ($res) {
            $response = 0;
        }

        mysqli_close($conn);
        return $response;
    }

    public function invalidateToken() {
        $response = 1;
        $conn = DbUtil::connect();
        $sql = "update authentication set expired_at='".gmdate('Y-m-d H:i:s')."' where user_id='".$this->id."'\n";
        $res = DbUtil::insertRecord($conn, $sql);

        if ($res) {
            $response = 0;
        }

        mysqli_close($conn);
        return $response;
    }

    public function extendTokenExpiry() {
        $response = 1;
        $conn = DbUtil::connect();
        $expiresAt = gmdate("Y-m-d H:i:s", strtotime('+24 hour'));
        $sql = "update authentication set expired_at='".$expiresAt."' where user_id='".$this->id."'\n";
        $res = DbUtil::insertRecord($conn, $sql);

        if ($res) {
            $response = 0;
        }
        mysqli_close($conn);
        return $response;
    }

    public function getAuthToken() {
        $conn = DbUtil::connect();
        $sql = "SELECT auth_token FROM authentication WHERE user_id='".$this->id."'\n";
        $sql .= " and expired_at>'".gmdate('Y-m-d H:i:s')."' order by id desc limit 1\n";
        $res = DbUtil::getSelectResult($conn, $sql);
        $row = $res->fetch_assoc();
        if (isset($row['auth_token']) && !empty($row['auth_token'])) {
            return $row['auth_token'];
        }
        return false;
    }

    public function getResetToken($ipAddress) {
        $conn = DbUtil::connect();
        $sql = "SELECT * FROM reset_password WHERE user_id='".$this->id."'\n";
        $sql .= " and closes_at is null and expired_at>'".gmdate('Y-m-d H:i:s')."';\n";
        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            if (isset($row['token']) && !empty($row['token']))
                return $row['token'];
        }

        $loginTime = time();
        $authToken = md5($this->id.$loginTime);
        $sql = "insert into reset_password (user_id, token, created_at, created_from, expires_at, closes_at)\n";
        $sql .= "values ('".$this->id."'";
        $sql .= ", '".$authToken."'";
        $sql .= ", '".gmdate('Y-m-d H:i:s')."'";
        $sql .= ", '".$ipAddress."'";
        $sql .= ", DATE_ADD('".gmdate('Y-m-d H:i:s')."', INTERVAL 2 HOUR)";
        $sql .= ", NULL)\n";
        $conn = DbUtil::connect();
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
        if ($res === true) {
            return $authToken;
        }
        return false;
    }

    public function resetPassword($token, $password) {
        $conn = DbUtil::connect();
        $sql = "SELECT * FROM reset_password WHERE user_id='".$this->id."' and closes_at is null and expires_at>'".gmdate('Y-m-d H:i:s');
        $sql .= "' and token='".$token."' ;\n";
        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            if (isset($row['token']) && !empty($row['token']) && $row['token'] == $token) {
                $this->changePassword($password);
                $this->closeResetToken($token);
                return true;
            }
        }
        return false;
    }

    public function closeResetToken($token) {
        $response = 1;
        $conn = DbUtil::connect();
        $sql = "update reset_password set expires_at='".gmdate('Y-m-d H:i:s')."', closes_at='".gmdate('Y-m-d H:i:s')."' where user_id='".$this->id;
        $sql .= "' and token='".$token."'\n";
        $res = DbUtil::insertRecord($conn, $sql);

        if ($res) {
            $response = 0;
        }

        mysqli_close($conn);
        return $response;
    }

    // -- Authentication section end --
    // -- Authorization section start --
    public function getUserRoles($organizationId, $departmentId=null) {
        if (isset($organizationId) && !empty($organizationId)) {
            $conn = DbUtil::connect();
            $sql = "select * from role where id in (";
            $sql .= "select role_id from user_role where user_organization_department_id in ";
            $sql .= "(select id from user_organization_department where user_id=".$this->id." and organization_id=".$organizationId;
            if (!empty($departmentId)) {
                $sql .= " and department_id=".$departmentId;
            }
            $sql .= "))\n";
            $res = DbUtil::getSelectResult($conn, $sql);
            $roles = parent::renderResultSet($res, Role::$fieldMap, new Role);
            return $roles;
        }
        return false;
    }

    public function getUserPermissions($userRole) {
        $conn = DbUtil::connect();
        $sql = "select * from permission where id in (select permission_id from role_permission where role_id=".$userRole->id.");\n";
        $res = DbUtil::getSelectResult($conn, $sql);
        $permissions = parent::renderResultSet($res, Permission::$fieldMap, new Permission);
        return $permissions;
    }

    public function getOrganizationDepartmentRoleData() {
        $otherData = array();
        $conn = DbUtil::connect();

        $sql = "SELECT GROUP_CONCAT(r.role) as role_id, GROUP_CONCAT(organization.name) AS organization_id,";
        $sql .= " GROUP_CONCAT(department.name) as department_id,";
        $sql .= " COALESCE((SELECT t.name FROM tag t WHERE t.user_id=user.id AND t.is_active=1 ORDER BY t.id LIMIT 1),";
        $sql .= " (SELECT t.name FROM tag t WHERE t.user_id=user.id AND t.is_active=0 ORDER BY t.id LIMIT 1)) AS tag_id";
        $sql .= " FROM `user` LEFT JOIN user_organization_department uod on uod.user_id=user.id";
        $sql .= " LEFT JOIN organization on organization.id=uod.organization_id";
        $sql .= " LEFT JOIN department on department.id=uod.department_id";
        $sql .= " LEFT JOIN user_role ur on ur.user_organization_department_id=uod.id";
        $sql .= " LEFT JOIN role r on r.id=ur.role_id";
        $sql .= " where user.id=".$this->id;
        $sql .= " GROUP BY user.id";

        $resultSet = DbUtil::getSelectResult($conn, $sql);

        if ($resultSet != null) {
            while ($row = $resultSet->fetch_assoc()) {
                if (!empty($row)) {
                    foreach ($row as $key=>$value) {
                        $fieldName = self::getFieldName($key);
                        $otherData[$fieldName] = $value;
                    }
                }
            }
        }
        return $otherData;
    }
    // -- Authorization section end --
    // -- Organizations section start --
    public function getOrganizations() {
        return Organization::getOrganizationsByUser($this->id);
    }

    public function getOrganizationIdLists($organizationId) {
        return Organization::getOrganizationIdLists($organizationId, array($organizationId));
    }

    public function isUserBelongToOrganization($organizationId) {
        if ($this->isActive == 0 || $this->isDeleted == 1) {
            return false;
        }
        return Organization::isUserBelongToOrganization($organizationId, $this->id);
    }
    // -- Organization section end --

    public static function getFieldName($key) {
        $fieldName = '';
        $tableTokens = explode("_", $key);
        if (isset($tableTokens) && !empty($tableTokens)) {
            foreach ($tableTokens as $token) {
                $fieldName .= ucfirst($token);
            }
        }
        return lcfirst($fieldName);
    }

    public static function getWeeklyUnresponsiveUsersCount($organizationIdsList) {
        $conn = DbUtil::connect();
        $utcDateBeforeWeek = gmdate('Y-m-d H:i:s', strtotime('-1 weeks'));

        $sql = "SELECT COUNT(DISTINCT(user.id)) as weeklyUnresponsiveUsersCount FROM user ";
        $sql .= "LEFT JOIN user_organization_department uod ON uod.user_id=user.id LEFT JOIN dispenser_tag_activity ON dispenser_tag_activity.user_id=user.id ";
        $sql .= "WHERE user.id NOT IN (SELECT DISTINCT(dispenser_tag_activity.user_id) FROM dispenser_tag_activity ";
        $sql .= "LEFT JOIN user_organization_department uodt ON uodt.user_id=dispenser_tag_activity.user_id ";
        $sql .= "WHERE dispenser_tag_activity.last_updated_at>='".$utcDateBeforeWeek."' AND dispenser_tag_activity.user_id IS NOT NULL ";
        $sql .= "AND uodt.organization_id IN (".$organizationIdsList.")) ";
        $sql .= "AND uod.organization_id IN (".$organizationIdsList.") AND user.is_active=1 AND user.is_deleted=0";

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $weeklyUnresponsiveUsersCountRec = $res->fetch_assoc()) {
            if (empty($weeklyUnresponsiveUsersCountRec['weeklyUnresponsiveUsersCount'])) {
                return 0;
            }
            return $weeklyUnresponsiveUsersCountRec['weeklyUnresponsiveUsersCount'];
        }
        return 0;
    }

    public static function getActiveUsersCount($organizationIdsList, $userRoleIds) {
        $conn = DbUtil::connect();

        $sql = "SELECT COUNT(*) AS active_users_count FROM (SELECT DISTINCT(user.id) FROM `user`";
        $sql .= " LEFT JOIN user_organization_department ON user_organization_department.user_id=user.id";
        $sql .= " LEFT JOIN user_role on user_role.user_organization_department_id=user_organization_department.id";
        $sql .= " WHERE user_organization_department.organization_id IN (".$organizationIdsList.") AND user_role.role_id in (".$userRoleIds.")";
        $sql .= " AND is_deleted=0 AND is_active=1 GROUP BY user_organization_department.user_id) AS userCount";

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $activeUsersCountRec = $res->fetch_assoc()) {
            if (empty($activeUsersCountRec['active_users_count'])) {
                return 0;
            }
            return $activeUsersCountRec['active_users_count'];
        }
        return 0;
    }

    public static function globalSearch($className, $searchString, $organizationIdsList) {
        $conn = DbUtil::connect();
        $searchResult = array();

        $sql = "SELECT concat('".$className."', ' = ', `user`.`id`) AS `id`, concat(`user`.`first_name`, ' ', `user`.`last_name`) AS `name`";
        $sql .= " FROM user LEFT JOIN user_organization_department ON user_organization_department.user_id=user.id ";
        $sql .= " WHERE user_organization_department.organization_id IN (".implode(",", $organizationIdsList).") AND (";
        $searchFieldsList = explode(",", $className::$searchFields);
        foreach($searchFieldsList as $field) {
            $sql .= "user.".trim($field)." LIKE '%".trim($searchString)."%' OR ";
        }
        $sql = rtrim($sql, " OR ");
        $sql .= ")";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $searchResult[$rec['id']] = $rec['name'];
            }
        }
        return $searchResult;
    }

    public static function getUsersByOrganization($organizationIdsList) {
        $userList = array();
        $conn = DbUtil::connect();
        $sql = "SELECT u.id, CONCAT(u.first_name, ' ', u.last_name) AS `name` FROM ".self::$tableName." AS u";
        $sql .= " JOIN user_organization_department uod ON uod.user_id=u.id";
        $sql .= " WHERE u.is_deleted=0 and u.is_active=1";
        if (!empty($organizationIdsList)) {
            $sql .= " AND uod.organization_id in (".$organizationIdsList.")";
        }
        $sql .= " group by u.id";
        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $userList[$rec['id']] = $rec['name'];
        }
        return $userList;
    }

    public static function updateByField($listValues, $conditionalField, $updateFields) {
        $conn = DbUtil::connect();
        $updateFieldMapping = array("update_status"=>"is_active");

        $sql = "UPDATE ".self::$tableName." set ";
        foreach ($updateFields as $key=>$value) {
            if (array_key_exists($key, $updateFieldMapping)) {
                $sql .= $updateFieldMapping[$key]."='".$value."', ";
                if ($key == 'update_status' && $value) {
                    $sql .= " invalid_login_attempts=0, ";
                }
            } else {
                $sql .= $key."='".$value."', ";
            }
        }
        $sql = rtrim($sql, ", ");
        $sql .= " WHERE ".$conditionalField." in (".$listValues.")";
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        }
        mysqli_close($conn);
        return $res;
    }

    public static function getUserIdsByType($userTypeId, $organizationIdsList) {
        $userList = array();
        $conn = DbUtil::connect();
        $sql = "SELECT user.id FROM ".self::$tableName." LEFT JOIN user_organization_department ON user_organization_department.user_id=user.id";
        $sql .= " WHERE user_type_id=".$userTypeId;
        if (!empty($organizationIdsList)) {
            $sql .= " AND user_organization_department.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $userList[] = $rec['id'];
        }
        return $userList;
    }

    public static function getOrganizationAdminUserList($userId, $organizationIdList, $userRoleId) {
        $userList = array();
        $conn = DbUtil::connect();
        $sql = "SELECT u.id, u.first_name, o.name AS organization_name, r.role AS role_name FROM user AS u";
        $sql .= " LEFT JOIN user_organization_department uod ON uod.user_id=u.id LEFT JOIN organization o ON o.id=uod.organization_id";
        $sql .= " LEFT JOIN user_role ur ON ur.user_organization_department_id=uod.id LEFT JOIN role r ON r.id=ur.role_id";
        $sql .= " WHERE u.is_active=1 AND u.is_deleted=0";
        if ($userRoleId == 7) {
            $sql .= " AND (u.id=".$userId." OR ur.role_id=4)";
        } else {
            $sql .= " AND (u.id=".$userId." OR ur.role_id=4 OR ur.role_id=7)";
        }
        if (!empty($organizationIdList)) {
            $sql .= " AND uod.organization_id in (".implode(",", $organizationIdList).")";
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $userList[$rec['id']] = $rec['first_name']." - ".$rec['organization_name']." - ".$rec['role_name'];
        }
        return $userList;
    }

    public static function getUserLastLogin($userId) {
        if ($user = User::get($userId)) {
            return $user->lastLogin;
        }
        return "";
    }

    public static function getEmailListByOrganization($organizationId, $notificationType) {
        $userEmailList = array();
        $conn = DbUtil::connect();
        $sql = "SELECT CONCAT(u.first_name, '', u.last_name) as name, u.email FROM user AS u";
        $sql .= " LEFT JOIN user_organization_department uod ON uod.user_id=u.id";
        $sql .= " LEFT JOIN user_role ur ON ur.user_organization_department_id=uod.id";
        $sql .= " WHERE uod.organization_id=".$organizationId." AND (ur.role_id=4 OR ur.role_id=5) AND u.is_active=1 AND u.is_deleted=0";
        $sql .= " AND u.email IS NOT NULL AND u.".$notificationType."=1";

        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $userEmailList[$rec['email']] = $rec['name'];
        }
        return $userEmailList;
    }

    public static function updateUserRole($listIds, $roleId) {
        $response = true;
        $conn = DbUtil::connect();
        $sql = "UPDATE user_role SET role_id=".$roleId." WHERE user_organization_department_id in (SELECT id FROM user_organization_department WHERE user_id in (".$listIds."))";
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $response = false;
        }
        mysqli_close($conn);
        return $response;
    }

    public static function updateUserType($listIds, $typeId) {
        $response = true;
        $conn = DbUtil::connect();
        $sql = "UPDATE user SET user_type_id=".$typeId." WHERE id in (".$listIds.")";
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $response = false;
        }
        mysqli_close($conn);
        return $response;
    }

    public static function getModuleAccess($moduleAccessId) {
        $packages = array('Maintenance Monitoring');
        if (!empty($moduleAccessId)) {
            $moduleAccess = ModuleAccess::find(array("id"=>$moduleAccessId), ModuleAccess::$tableName, ModuleAccess::$fieldMap);
            if ($moduleAccess) {
                $packages = explode(",", $moduleAccess[0]->packages);
            }
        }
        return $packages;
    }
}
?>
