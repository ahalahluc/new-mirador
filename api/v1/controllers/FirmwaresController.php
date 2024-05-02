<?php
require_once (SERVICE_DIR.'FirmwareService.php');

class FirmwaresController extends BaseController {
    public $service = null;
    private static $REQUIRED_PARAMS = array();

    public function __construct($request) {
        parent::__construct($request);
        $this->service = new FirmwareService();
    }

    public function getService () {
        return $this->service;
    }

    public function processAPI() {
        try {
            if ($this->checkAccess == true) {
                $response = $this->checkTokenValidity();
                if ($response['message'] != 'Success') {
                    if (!empty($this->dispenserId)) {
                        $this->logApiCall($this->dispenserId, $response);
                    } else {
                        $this->logApiCall(0, $response);
                    }
                    return $this->_response($response);
                }
            }
            if (method_exists($this, $this->endpoint)) {
                $result = $this->{$this->endpoint}($this->args);
                if (!empty($result['code']) && $result['code'] != 200) {
                    return $this->_response($result);
                }
            } else {
                return $this->_response("No Endpoint: $this->endpoint", 404);
            }
        } catch (Exception $e) {
            $response = $this->prepareResponse($e->getMessage(), 1);
            return $this->_response($response);
        }
    }

    public function firmwares($args) {
        if ($this->method != 'GET') {
            $result = array('code'=>405, 'message'=>'Method Not Allowed');
            $this->logApiCall($this->dispenserId, $result);
            return $result;
        }
        $result = array('code'=>200, 'message'=>'Success');
        $fileName = (!empty($args[1]))?$args[1]:((!empty($args[0]))?$args[0]:-1);
        $filePath = OTA_FIRMWARE_DOWNLOAD_LOCATION.$fileName;
        if (file_exists($filePath)) {
            try {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename='.basename($filePath));
                header('Content-Transfer-Encoding: binary');
                header('Expires: 0');
                header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
                header('Pragma: public');
                header('Content-Length: '.filesize($filePath));
                ob_clean();
                flush();
                $this->logApiCall($this->dispenserId, $result);
                readfile($filePath);
            } catch (Exception $e) {
                $result['code'] = 500;
                $result['message'] = 'Error while fetching file content';
                $this->logApiCall($this->dispenserId, $result);
                return $result;
            }
        } else {
            $result['code'] = 400;
            $result['message'] = 'Invalid File';
            $this->logApiCall($this->dispenserId, $result);
            return $result;
        }
    }

    public function getDefaultFilters() {
        return parent::getDefaultFilters();
    }
}
?>
