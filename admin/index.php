<?php
error_reporting(E_ALL ^ E_DEPRECATED);
ini_set('display_errors', 1);

include_once 'conf/config.php';
include_once 'conf/version.php';
include_once MODEL.'User.php';
include_once CONTROLLER.'BaseController.php';
include_once CONTROLLER.'AuthenticationController.php';
include_once CONTROLLER.'EmailController.php';
include_once VIEW.'validation.php';

$args = array();
if (!empty($_GET['request'])) {
    $args = explode('/', rtrim($_GET['request'], '/'));
}

if (strpos($_SERVER['REQUEST_URI'], 'chart.umd.js.map') === false && strpos($_SERVER['REQUEST_URI'], 'bootstrap.bundle.min.js.map') === false
    && strpos($_SERVER['REQUEST_URI'], 'pdfmake.min.js.map') === false && strpos($_SERVER['REQUEST_URI'], 'adminlte.js.map') === false
    && strpos($_SERVER['REQUEST_URI'], 'adminlte.min.css.map') === false) {
    $clientIPAddress = getenv('HTTP_CLIENT_IP')?:getenv('HTTP_X_FORWARDED_FOR')?:getenv('HTTP_X_FORWARDED')?:getenv('HTTP_FORWARDED_FOR')?:getenv('HTTP_FORWARDED')?:getenv('REMOTE_ADDR');
    $logMsg = "https://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'].$_SERVER['QUERY_STRING'].PHP_EOL;
    $logMsg .= "IP: ".$clientIPAddress.PHP_EOL;
    $logMsg .= json_encode($_REQUEST).PHP_EOL;
    $logMsg .= "----------------------------------------------------------------------------------------------------------------------------------------------------------------".PHP_EOL;
    file_put_contents(FILES."admin_logs/log-".date('Y-m-d').".txt", $logMsg, FILE_APPEND);
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();

    if (isset($_SESSION["LAST_ACCESSED_AT"]) && !empty($_SESSION['user'])) {
        if ($_SESSION["LAST_ACCESSED_AT"]+1440 < time()) {
            session_destroy();
            if (isset($args) && !empty($args[0]) && $args[0] == "checkUserSession") {
                echo json_encode(array('success'=>-1, 'data'=>'session expired'));
                exit;
            } else {
                $url = $_SERVER['REQUEST_SCHEME']."://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
                header("Location: ".$url);
            }
        } else {
            $_SESSION["LAST_ACCESSED_AT"] = time();
        }
    } else {
        $_SESSION["LAST_ACCESSED_AT"] = time();
    }
}

if (empty($_REQUEST['request']) && $_SESSION['moduleAccessLevel'] <= 3 && $userRole != 6) {
    header("Location: ".BASE_ADMIN."MaintenanceMonitoring");
}

if (isset($args) && isset($args[0]) && !empty($args[0]) && $args[0] == "download") {
    include VIEW.'download.php';
    exit;
}

$user = "";
if (!empty($_SESSION['user'])) {
    $user = $_SESSION['user'];
}

$_SESSION['displaySidebarMenu'] = true;
$authenticationController = new AuthenticationController();

if (isset($args) && isset($args[0]) && !empty($args[0]) && $args[0] == "checkUserSession") {
    if (empty($_SESSION['user'])) {
        echo json_encode(array('success'=>-1, 'data'=>'session expired'));
    } else {
        echo json_encode(array('success'=>1, 'data'=>'session continue'));
    }
    exit;
}

$params = null;
if (!empty($_REQUEST)) {
    foreach ($_REQUEST as $key=>$value) {
        if (is_array($value)) {
            $params[$key] = $value;
        } else {
            $params[$key] = htmlentities($value, ENT_QUOTES, 'UTF-8');
        }
    }
}

if ($user instanceof User) {
    $_SESSION['emailNotificationUnRead'] = EmailController::getUnreadNotificationNumber();
    $authenticationController->setUser($user);
    if (isset($args) && isset($args[0]) && !empty($args[0]) && $args[0] == "logout") {
        $authenticationController->logout();
    } else if (isset($args) && isset($args[0]) && !empty($args[0]) && $args[0] == "ChangeUserRole") {
        $authenticationController->changeUserRole($args[1]);
    } else {
        $type = (!empty($args[0])?$args[0]:"");
        $id = (!empty($args[1])?$args[1]:"");
        $operation = (!empty($args[2])?$args[2]:"GET");

        if (isset($params['id'])) {
            $id = $params['id'];
        }

        $ajax = false;
        if (isset($params['ajax'])) {
            $ajax = $params['ajax'];
        }

        if (!empty($type)) {
            if ($authenticationController->userHasPermission($user, $type, $operation)) {
                $controllerName = $type.'Controller';
                $controllerPath = CONTROLLER.$controllerName.'.php';
                if (file_exists($controllerPath)) {
                    include_once $controllerPath;
                    $controller = new $controllerName($ajax);
                    $controller->setUser($user);
                    if (!empty($_POST[SAVE]) && $_POST[SAVE] == SAVE) {
                        $files = @$_FILES;
                        $controller->saveEntity($id, $type, $_POST, $files);
                    } else if ($operation == 'GET') {
                        if ($type == 'UserProfile' && $id != $user->id) {
                            if (!empty($_SESSION['userRoleId']) && in_array($_SESSION['userRoleId'], array(1, 2, 7)) && in_array($_SESSION['organizationId'], $_SESSION['loginUserOrganizationIdList'])) {
                                $controller->showEntity($id, $type, false, false, $ajax);
                            } else {
                                header("Location: ".BASE_ADMIN);
                            }
                        } else {
                            $editPermission = $authenticationController->userHasPermission($user, $type, 'PUT');
                            $deletePermission = $authenticationController->userHasPermission($user, $type, 'DELETE');
                            if (!empty($id)) {
                                $userHasPermission = $controller->checkEntityPermission($id, $_SESSION['organizationIdList']);
                                if ($userHasPermission) {
                                    $controller->showEntity($id, $type, $editPermission, $deletePermission, $ajax);
                                } else {
                                    header("Location: ".BASE_ADMIN);
                                }
                            } else {
                                $controller->showList($type, $editPermission, $deletePermission, $ajax, $params);
                            }
                        }
                    } else if ($operation == 'POST' || $operation == 'PUT') {
                        if ($type == 'UserProfile' && $id != $user->id) {
                            header("Location: ".BASE_ADMIN);
                        } else {
                            $userHasPermission = $controller->checkEntityPermission($id, $_SESSION['organizationIdList']);
                            if ($id < 0 || $userHasPermission) {
                                $controller->editEntity($id, $type);
                            } else {
                                header("Location: ".BASE_ADMIN);
                            }
                        }
                    } else if ($operation == 'DELETE') {
                        $userHasPermission = $controller->checkEntityPermission($id, $_SESSION['organizationIdList']);
                        if ($id < 0 || $userHasPermission) {
                            $controller->deleteEntity($id);
                        } else {
                            header("Location: ".BASE_ADMIN);
                        }
                    } else if ($operation == 'ChangePassword') {
                        if ($id == $user->id) {
                            $controller->changePassword($id, $type);
                        } else {
                            header("Location: ".BASE_ADMIN);
                        }
                    } else if ($operation == 'SavePassword') {
                        $controller->savePassword($id, $_POST);
                    }
                } else {
                    $errorMessage = 'Invalid contoller';
                    $_SESSION['displaySidebarMenu'] = false;
                    include VIEW.'dashboardView.php';
                }
            } else {
                if ($ajax == true) {
                    $response = new Response();
                    $response->code = 403;
                    $response->message = "You do not have permission to perform the task!";
                    echo json_encode($response);
                } else {
                    $errorMessage = "You do not have permission to perform the task!!";
                    $_SESSION['displaySidebarMenu'] = false;
                    include VIEW.'dashboardView.php';
                }
            }
        } else {
            $_SESSION['displaySidebarMenu'] = false;
            include VIEW.'dashboardView.php';
        }
    }
} else {
    if (!empty($params['login']) && $params['login'] == 'Login') {
        $redirectURL = (!empty($params['redirectURL']))?$params['redirectURL']:'';
        $authenticationController->verifyLogin($params['email'], $params['password'], $redirectURL);
    } else if (!empty($params['request'])) {
        if ($params['request'] == 'resetPassword') {
            $requestToken = (!empty($params['token']))?$params['token']:'';
            $authenticationController->resetPassword($requestToken);
        } else if ($params['request'] == 'reset' && !empty($params['token'])) {
            $authenticationController->resetPasswordProcess($_POST);
        } else if ($params['request'] == 'forgotPassword') {
            $authenticationController->forgotPassword($_POST);
        } else if ($params['request'] == 'login') {
            $requestEmail = (!empty($params['email']))?$params['email']:'';
            $sessionRedirectURL = (!empty($_SESSION['REDIRECT_URL']))?$_SESSION['REDIRECT_URL']:'';
            $authenticationController->login($requestEmail, $sessionRedirectURL);
        } else {
            if (!empty($_SERVER['REDIRECT_URL']) && strpos($_SERVER['REDIRECT_URL'], 'logout') === false && strpos($_SERVER['REDIRECT_URL'], 'login') === false) {
                if (!empty($_SERVER['REDIRECT_URL']) && preg_match("/^[0-9a-zA-Z _\-=]*$/", trim(str_replace('/', '', $_SERVER['REDIRECT_URL'])))) {
                    $_SESSION['REDIRECT_URL'] = $_SERVER['REDIRECT_URL'];
                } else {
                    unset($_SESSION['REDIRECT_URL']);
                }
            }
            header("Location: ".BASE_ADMIN."login");
            exit;
        }
    } else {
        if (!empty($_SERVER['REDIRECT_URL']) && strpos($_SERVER['REDIRECT_URL'], 'logout') === false && strpos($_SERVER['REDIRECT_URL'], 'login') === false) {
            if (!empty($_SERVER['REDIRECT_URL']) && preg_match("/^[0-9a-zA-Z _\-=]*$/", trim(str_replace('/', '', $_SERVER['REDIRECT_URL'])))) {
                $_SESSION['REDIRECT_URL'] = $_SERVER['REDIRECT_URL'];
            } else {
                unset($_SESSION['REDIRECT_URL']);
            }
        }
        header("Location: ".BASE_ADMIN."login");
        exit;
    }
}
?>
