<?php
require_once (SERVICE_DIR.'EventService.php');

class EventController extends BaseController {
    public $service = null;
    private static $REQUIRED_PARAMS = array();

    public function __construct($request) {
        parent::__construct($request);
        $this->service = new EventService();
    }

    public function getService () {
        return $this->service;
    }

    public function event($args) {
        $result = array('code'=>404, 'message'=>'Not Found');
        if ($this->method != 'POST') {
            $result = array('code'=>405, 'message'=>'Method Not Allowed');
        } else {
            $id = (!empty($args[2]))?$args[2]:((!empty($args[1]))?$args[1]:(!empty($args[0])?$args[0]:-1));
            if (empty($this->request)) {
                $result = array('code'=>422, 'message'=>'Invalid JSON Data');
            } else {
                if (!is_array($this->request) && (strpos(strtolower($this->request), 'insert ') !== false || strpos(strtolower($this->request), 'delete ') !== false
                    || strpos(strtolower($this->request), 'update ') !== false || strpos(strtolower($this->request), 'alter ') !== false
                    || strpos(strtolower($this->request), 'drop ') !== false || strpos(strtolower($this->request), 'sleep (') !== false
                    || strpos(strtolower($this->request), 'kill ') !== false || strpos(strtolower($this->request), 'union ') !== false
                    || strpos(strtolower($this->request), 'sleep(') !== false || strpos(strtolower($this->request), 'select ') !== false
                    || strpos(strtolower($this->request), '<script') !== false)) {
                        $this->request = str_replace('script', 'script_tag', $this->request);
                        $result = array('code'=>422, 'message'=>'Invalid JSON Data');
                } else {
                    $statusData = json_decode((!empty($this->request))?$this->request:'{}');
                    if ($id == 'signOfLife') {
                        $result = $this->getService()->signOfLife($this->dispenserId, $statusData);
                    } else if ($id == 'scan') {
                        $result = $this->getService()->scan($this->dispenserId, $statusData);
                    } else if ($id == 'sanitization') {
                        $tokenResponse = $this->checkTokenValidity();
                        if ($this->dispenserId) {
                            $result = $this->getService()->sanitization($this->dispenserId, $statusData);
                            if ($tokenResponse && $tokenResponse['code'] && $tokenResponse['code'] != 200) {
                                $result['code'] = $tokenResponse['code'];
                                $result['message'] = $tokenResponse['message'];
                            }
                        } else {
                            $result = $tokenResponse;
                        }
                    }
                }
            }
        }
        if ($this->dispenserId) {
            $this->logApiCall($this->dispenserId, $result);
        } else {
            $this->logApiCall(0, $result);
        }
        return $result;
    }

    public function getDefaultFilters() {
        return parent::getDefaultFilters();
    }
}
?>
