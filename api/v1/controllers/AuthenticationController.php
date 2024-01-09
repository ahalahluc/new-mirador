<?php
require_once (SERVICE_DIR.'AuthenticationService.php');

class AuthenticationController extends BaseController {
    public $service = null;

    public function __construct($request) {
        parent::__construct($request);
        $this->service = new AuthenticationService();
    }

    public function getService () {
        return $this->service;
    }

    public function auth ($args) {
        $id = (!empty($args[0]))?$args[0]:-1;
        $responseObject = "";
        $msg = "Success";
        $code = 200;

        $validationResponse = $this->verifyRequiredParams();

        if ($validationResponse == 'Success') {
            $params = (array) json_decode($this->request);
            if ($id == "token") {
                $responseObject = $this->getService()->getToken($params['client_id'], $params['client_secret']);
                if (!$responseObject) {
                    $msg = 'Incorrect client_id or client_secret';
                    $code = 401;
                    $responseObject = '';
                }
            } else {
                $msg = 'Invalid URI';
                $code = 400;
            }
        } else {
            $msg = $validationResponse;
            $code = 400;
        }
        $dispenserId = 0;
        if (!empty($responseObject["dispenserId"])) {
            $dispenserId = $responseObject['dispenserId'];
            unset($responseObject['dispenserId']);
        }
        $result = $this->prepareResponse($msg, $code, $responseObject);
        $this->logApiCall($dispenserId, $result);
        return $result;
    }

    public function getDefaultFilters() {
        $filters = parent::getDefaultFilters();
        return $filters;
    }

    public function getRequiredParams() {
        $id = (isset($this->args[0]) && !empty($this->args[0]))?$this->args[0]:-1;
        if ($id == 'token') {
            return array('client_id', 'client_secret');
        }
    }
}
?>