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
        if (isset($_REQUEST['id'])) {
            $id = $_REQUEST['id'];
        }

        $params = null;
        if (!empty($_REQUEST)) {
            $params = $_REQUEST;
        }

        $ajax = false;
        if (isset($_REQUEST['ajax'])) {
            $ajax = $_REQUEST['ajax'];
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
                            header("Location: ".BASE_ADMIN);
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
    if (@$_REQUEST['login'] == 'Login') {
        $redirectURL = (!empty($_REQUEST['redirectURL']))?$_REQUEST['redirectURL']:'';
        $authenticationController->verifyLogin($_REQUEST['email'], $_REQUEST['password'], $redirectURL);
    } else if (@$_REQUEST['request'] == 'resetPassword') {
        $authenticationController->resetPassword(@$_REQUEST['token']);
    } else if (@$_REQUEST['request'] == 'reset' && @$_REQUEST['token'] != null) {
        $authenticationController->resetPasswordProcess($_POST);
    } else if (@$_REQUEST['request'] == 'forgotPassword') {
        $authenticationController->forgotPassword($_POST);
    } else if (@$_REQUEST['request'] == 'login') {
        $authenticationController->login(@$_REQUEST['email'], @$_SESSION['REDIRECT_URL']);
    } else {
        if (!empty($_SERVER['REDIRECT_URL']) && strpos($_SERVER['REDIRECT_URL'], 'logout') === false && strpos($_SERVER['REDIRECT_URL'], 'login') === false) {
            $_SESSION['REDIRECT_URL'] = $_SERVER['REDIRECT_URL'];
        }
        header("Location: ".BASE_ADMIN."login");
        exit;
    }
}
?>
