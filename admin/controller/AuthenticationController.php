<?php
include_once ADMIN_UTIL.'Util.php';
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'ResetPassword.php');
require_once (DB_MODEL.'ModuleAccess.php');
require_once (VIEW.'validation.php');

class AuthenticationController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function login($email=null, $redirectURL=null) {
        if ($email != null) {
            Util::sendForgotPasswordEmail($email);
            $errorMessage = "Please check your email(".$email.") for further instruction to reset password.";
            $class = 'valid-feedback';
        }
        include VIEW.'loginView.php';
    }

    public function verifyLogin($email, $password, $redirectURL=null) {
        try {
            $validation = new Validation();
            if (empty($email) || empty($password) || !$validation->validateEmail($email)) {
                throw new Exception("Please enter valid email address and password.");
            }
            $user = User::getUserByEmail($email);
            if ($user instanceof User) {
                if ($user->isActive == 0) {
                    throw new Exception("Please enter valid email address and password.");
                }
                if ($user->verifyPassword($password)) {
                    $organizations = $user->getOrganizations();
                    if ($organizations === false || empty($organizations)) {
                        unset($_SESSION['user']);
                        throw new Exception("Unknown or Invalid organization associated with user.");
                    } else {
                        $this->cachePermissions($user, $organizations[0]->id, null);
                        $moduleAccessPackages = $user->getModuleAccess($organizations[0]->moduleAccessId);
                        if ($_SESSION['roleId'] == 6 && !in_array('End-User Logins', $moduleAccessPackages)) {
                            unset($_SESSION['user']);
                            throw new Exception("Access Denied.");
                        }
                        $_SESSION['user'] = $user;
                        $_SESSION['userId'] = $user->id;
                        $user->lastLogin = gmdate('Y-m-d H:i:s');
                        $user->invalidLoginAttempts = 0;
                        $user->save();
                        $this->setUser($user);
                        $_SESSION['organizations'] = $organizations;
                        $_SESSION['organizationId'] = $organizations[0]->id;
                        $_SESSION['loginUserOrganizationId'] = $organizations[0]->id;
                        $_SESSION['moduleAccess'] = $moduleAccessPackages;
                        $moduleAccess = ModuleAccess::get($organizations[0]->moduleAccessId);
                        $_SESSION['moduleAccessLevel'] = $moduleAccess->accessLevel;
                        $_SESSION['departmentId'] = null;
                        if (!empty($_SESSION['roleId']) && $_SESSION['roleId'] == 6) {
                            $userOrganizationList = array();
                            foreach ($organizations as $organization) {
                                $userOrganizationList[] = $organization->id;
                            }
                            $_SESSION['organizationIdList'] = $userOrganizationList;
                            $_SESSION['loginUserOrganizationIdList'] = $userOrganizationList;
                        } else {
                            $_SESSION['organizationIdList'] = $user->getOrganizationIdLists($organizations[0]->id);
                            $_SESSION['loginUserOrganizationIdList'] = $_SESSION['organizationIdList'];
                        }
                        if (!empty($_SESSION['roleId'])) {
                            $_SESSION['userRoleId'] = $_SESSION['roleId'];
                        }
                        $url = BASE_ADMIN;
                        if ($_SESSION['moduleAccessLevel'] <= 3 && $_SESSION['roleId'] != 6) {
                            $url = BASE_ADMIN.'MaintenanceMonitoring';
                        }
                        if (!empty($redirectURL) && strpos($redirectURL, 'Dashboard') === false && strpos($redirectURL, '.css') === false) {
                            $url = $_SERVER['REQUEST_SCHEME']."://".$_SERVER['HTTP_HOST'].$redirectURL;
                        }
                        header("Location: ".$url);
                        return;
                    }
                } else {
                    if ($user->invalidLoginAttempts >= 4) {
                        $user->isActive = 0;
                        $errorMessage = "Maximum invalid attempts exceeded. These credentials have been blocked. Please contact the Mirador team for further assistance.";
                    } else {
                        $errorMessage = "Please enter valid email address and password.";
                    }
                    $user->invalidLoginAttempts = $user->invalidLoginAttempts+1;
                    $user->save();
                }
            } else {
                throw new Exception("Please enter valid email address and password.");
            }
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
        }
        include VIEW.'loginView.php';
    }

    public function forgotPassword($params) {
        if (!empty($params['action']) && $params['action'] == 'forgotPassword') {
            $emailErr = '';
            $validation = new Validation();
            if (empty($params['email']) || !$validation->validateEmail($params['email'])) {
                $emailErr = 'Please enter valid email address.';
            }
            if (empty($emailErr)) {
                $user = User::getUserByEmail($params['email']);
                if (!empty($user)) {
                    $sendForgotPasswordEmail = Util::sendForgotPasswordEmail($user);
                    if ($sendForgotPasswordEmail['code'] == 202) {
                        $emailErr = 'Password Reset link has been sent to '.$params['email'].'. This link expires in one hour.';
                        $class = 'valid-feedback';
                    } else {
                        $emailErr = 'Something went wrong. Please try again.';
                    }
                } else {
                    $emailErr = 'Email does not exist.';
                }
            }
        }
        include VIEW.'forgotPassword.php';
    }

    public function resetPassword($token) {
        $user = User::getUserByResetToken($token);
        if ($user !== false && $user != null && $user->id > 0) {
            $curDate = gmdate("Y-m-d H:i:s");
            //$token = @$_REQUEST['token'];
            $resetPassword = ResetPassword::getResetPasswordByToken($token);
            if ((empty($resetPassword)) || ((!empty($resetPassword) && (strtotime($resetPassword->closesAt) > 0 || $resetPassword->expiresAt < $curDate)))) {
                $passwordErr = "<h5>This forget password link has been expired</h5>";
                $class = "invalid";
            }
            include VIEW.'resetPasswordView.php';
        } else {
            $errorMessage = "This forget password link has been expired";
            include VIEW.'loginView.php';
        }
    }

    public function resetPasswordProcess($params) {
        $user = User::getUserByResetToken($params['token']);
        $changed = false;
        if (!empty($user) && $user->id > 0) {
            if (!empty($params['password']) && !empty($params['cpassword']) && $params['password'] == $params['cpassword']) {
                $user->changePassword($params['password']);
                $resetPassword = ResetPassword::getResetPasswordByToken($params['token']);
                $resetPassword->closesAt = gmdate("Y-m-d H:i:s");
                $resetPassword->save();
                //$user->deleteToken();
                $changed = true;
            }
        }
        if ($changed) {
            $errorMessage = "Congratulations! Your password has been updated successfully.";
            $class = 'valid-feedback';
        } else {
            $errorMessage = "Password change failed, Please contact administrator!!";
        }
        include VIEW.'loginView.php';
    }

    public function logout() {
        $this->setUser(null);
        include VIEW.'logoutView.php';
    }

    public function changeUserRole($userId) {
        $user = User::get($userId);
        $organizations = $user->getOrganizations();
        if (!empty($organizations)) {
            $this->cachePermissions($user, $organizations[0]->id, null);
            $_SESSION['userId'] = $userId;
            $_SESSION['organizations'] = $organizations;
            $_SESSION['organizationId'] = $organizations[0]->id;
            $_SESSION['departmentId'] = null;
            $_SESSION['organizationIdList'] = $user->getOrganizationIdLists($organizations[0]->id);
            $_SESSION['moduleAccess'] = $user->getModuleAccess($organizations[0]->moduleAccessId);
            $moduleAccess = ModuleAccess::get($organizations[0]->moduleAccessId);
            $_SESSION['moduleAccessLevel'] = $moduleAccess->accessLevel;
            $cookieNotToClearArray = array('PHPSESSID', 'screenWidth', 'AWSALBCORS', 'AWSALB');
            foreach ($_COOKIE as $key=>$value) {
                if (!in_array($key, $cookieNotToClearArray)) {
                    unset($_COOKIE[$key]);
                    setcookie($key, '', -1, '/');
                }
            }
        }
        $response = new Response();
        $response->code = 0;
        $response->message = "SUCCESS";
        $response->url = BASE_ADMIN;
        if ($_SESSION['moduleAccessLevel'] <= 3 && $_SESSION['roleId'] != 6) {
            $response->url .= 'MaintenanceMonitoring';
        }
        echo json_encode($response);
    }

    private function cachePermissions($user, $organizationId, $departmentId) {
        $permissions = array();
        $_SESSION['role'] = "";
        $_SESSION['roleId'] = "";
        $role = $user->getUserRoles($organizationId, $departmentId);
        if (!empty($role)) {
            $_SESSION['role'] = $role[0]->role;
            $_SESSION['roleId'] = $role[0]->id;

            $userPermissions = $user->getUserPermissions($role[0]);
            if ($userPermissions !== false && !empty($userPermissions)) {
                foreach ($userPermissions as $permission) {
                    if (!in_array($permission, $permissions, true)) {
                        $permissions[$permission->entity][] = $permission->operation;
                    }
                }
            }
            $_SESSION['permissions'] = $permissions;
        } else {
            throw new Exception("These credentials are not configured. Please contact the Mirador team for further assistance.");
        }
    }

    public static function userHasPermission($user, $type, $operation) {
        if (!($user instanceof User)) {
            return false;
        }
        if ($operation == 'ChangePassword' || $operation == 'SavePassword' || $type == 'Dashboard') {
            return true;
        }
        $permissions = @$_SESSION['permissions'];
        $type = strtoupper(trim($type));
        if (!empty($permissions) && !empty($permissions[$type]) && in_array($operation, $permissions[$type])) {
            return true;
        }
        return false;
    }
}
