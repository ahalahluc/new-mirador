<?php
abstract class BaseController {

    protected $method = '';
    protected $requestHeader = '';
    protected $endpoint = '';
    protected $args = Array();
    protected $file = null;
    public $messages = '';
    protected $methodName = '';
    protected $putData = '';
    protected $customerToken = null;
    protected $checkAccess = true;
    protected $tenantKey = null;
    protected $userId = null;
    protected $tenantDetail = null;
    protected $role = null;
    protected $request = null;
    protected $dispenserId = null;
    /**
     * Constructor: __construct
     * Allow for CORS, assemble and pre-process the data
     */
    public function __construct($request) {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: *");
        header("Access-Control-Allow-Headers: customer-token");
        header("Access-Control-Allow-Headers: tenant-key");
        header('Content-Type: application/json');

        $this->args = explode('/', rtrim($request, '/'));
        $this->endpoint = array_shift($this->args);
        $this->requestHeader = apache_request_headers();

        // Special case: sanitization event should be processed even for no autorization
        if ($this->endpoint == "auth")
            $this->checkAccess = false;
        if (isset($this->requestHeader['Authorization']) && !empty($this->requestHeader['Authorization']))
            $this->customerToken = $this->requestHeader['Authorization'];
        if (isset($this->requestHeader['tenant-key']) && !empty($this->requestHeader['tenant-key']))
            $this->tenantKey = $this->requestHeader['tenant-key'];

        Global $messages;
        $this->messages = $messages;

        $this->method = strtoupper($_SERVER['REQUEST_METHOD']);
        switch ($this->method) {
            case 'POST':
                $this->request = file_get_contents("php://input");
                if (empty($this->request)) {
                    $this->request = json_encode(array());
                }
                $this->methodName = 'create';
                break;
            case 'GET':
                $this->request = $this->_cleanInputs($_GET);
                $this->methodName = 'get';
                break;
            default:
                $this->_response('Method Not Allowed', 405);
                break;
        }
    }

    public abstract function getService();

    public function getRequiredParams() {
        return array();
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
                return $this->_response($this->{$this->endpoint}($this->args));
            } else if (method_exists($this, $this->methodName)) {
                return $this->_response($this->{$this->methodName}($this->args));
            }
            return $this->_response($this->prepareResponse("No Endpoint: $this->endpoint", 404));
        } catch (Exception $e) {
            $response = $this->prepareResponse($e->getMessage(), 1);
            $this->logApiCall(0, $response);
            return $this->_response($response);
        }
    }

    protected function _response($data, $status=200) {
        $statusCode = $status;
        if ($data && !empty($data['code'])) {
            $statusCode = $data['code'];
        }
        if (!empty($data['message']) && !empty($this->messages[$data['message']])) {
            $data['message'] = $this->messages[$data['message']];
        }
        if (!empty($data['eventTime'])) {
            unset($data['eventTime']);
        }
        $jsonData = json_encode($data);
        header("HTTP/1.1 " . $statusCode . " " . $this->_requestStatus($statusCode));
        header("Content-Length: ".strlen($jsonData));
        return $jsonData;
    }

    private function isSanitizationEvent() {
        if (in_array('sanitization', $this->args))
            return true;
        return false;
    }
    private function _cleanInputs($data) {
        $clean_input = Array();
        if (is_array($data)) {
            foreach ($data as $k => $v) {
                $clean_input[$k] = $this->_cleanInputs($v);
            }
        } else {
            $clean_input = trim(strip_tags($data));
        }
        return $clean_input;
    }

    private function _requestStatus($code) {
        $status = array(
            200 => 'OK',
            201 => 'Created',
            202 => 'Accepted',
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            405 => 'Method Not Allowed',
            422 => 'Unprocessable Content',
            500 => 'Internal Server Error',
            501 => 'Not Implemented',
            502 => 'Bad Gateway',
            503 => 'Service Unavailable',
            504 => 'Gateway Timeout',
            505 => 'HTTP Version Not Supported'
        );
        return (!empty($status[$code]))?$status[$code]:$status[500];
    }

    public function getPutRequestData() {
        // Fetch content and determine boundary
        $raw_data = file_get_contents('php://input');
        $boundary = substr($raw_data, 0, strpos($raw_data, "\r\n"));
        // Fetch each part
        $parts = array_slice(explode($boundary, $raw_data), 1);
        $data = array();

        foreach ($parts as $part) {
            // If this is the last part, break
            if ($part == "--\r\n") break;

            // Separate content from headers
            $part = ltrim($part, "\r\n");
            list($raw_headers, $body) = explode("\r\n\r\n", $part, 2);

            // Parse the headers list
            $raw_headers = explode("\r\n", $raw_headers);
            $headers = array();
            foreach ($raw_headers as $header) {
                list($name, $value) = explode(':', $header);
                $headers[strtolower($name)] = ltrim($value, ' ');
            }

            // Parse the Content-Disposition to get the field name, etc.
            if (isset($headers['content-disposition'])) {
                $filename = null;
                preg_match(
                    '/^(.+); *name="([^"]+)"(; *filename="([^"]+)")?/',
                    $headers['content-disposition'],
                    $matches
                );
                list(, $type, $name) = $matches;
                isset($matches[4]) and $filename = $matches[4];

                // handle your fields here
                switch ($name) {
                    // this is a file upload
                    case 'userfile':
                        file_put_contents($filename, $body);
                        break;

                    // default for all other files is to populate $data
                    default:
                        $data[$name] = substr($body, 0, strlen($body) - 2);
                        break;
                }
            }
        }
        return $data;
    }

    /**
     * Verifying required params posted or not
     */
    public function verifyRequiredParams($paramsToCheck=null) {
        if ($paramsToCheck == null)
            $required_fields = $this->getRequiredParams();
        else
            $required_fields = $paramsToCheck;

        if (!empty($required_fields)) {
            $error = false;
            $error_fields = "";
            $request_params = array();
            $request_params = $_REQUEST;
            // Handling PUT request params
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                parse_str($this->request, $request_params);
            }
            // Handling only json as of now
            if (is_array($this->request)) {
                $input = (object) $this->request;
            } else {
                $input = json_decode($this->request);
            }
            if ($input != null) {
                foreach ($required_fields as $field) {
                    if (!isset($input->$field) || strlen(trim(print_r($input->$field, true))) <= 0) {
                        $error = true;
                        $error_fields .= $field . ', ';
                    }
                }
            } else {
                return 'Invalid Json';
            }
            if ($error) {
                // Required field(s) are missing or empty
                // echo error json and stop the app
                $response = array();
                return 'Required field(s) ' . substr($error_fields, 0, -2) . ' is missing or empty';
            }
        }
        return 'Success';
    }

    public function getDefaultFilters() {
        $filters = array();
        $offset = 0;
        $limit = 20;
        $sortBy = "id";
        $sortOrder = "asc";

        if (isset($this->request['offset']))
            $offset = $this->request['offset'];
        if (isset($this->request["limit"])) {
            if ($this->request["limit"] == 'all') {
                $limit = 9999;
            } else {
                $limit = $this->request["limit"];
            }
        }
        if (isset($this->request["sortBy"]))
            $sortBy = $this->request["sortBy"];
        if (isset($this->request["sortOrder"]))
            $sortOrder = $this->request["sortOrder"];

        $filters['offset'] = $offset;
        $filters['limit'] = $limit;
        $filters['sortBy'] = $sortBy;
        $filters['sortOrder'] = $sortOrder;
        if (isset($this->userId) && !empty($this->userId) && $this->userId != 1) {
            $filters['user_id'] = $this->userId;
            if (isset($this->tenantDetail) && !empty($this->tenantDetail) && isset($this->tenantDetail->id)) {
                $filters['tenant_id'] = $this->tenantDetail->id;
            }
        }
        return $filters;
    }

    public function prepareResponse($message, $code=0, $object=null) {
        $response = array();
        if (isset($object) && !empty($object)) {
            $response['code'] = ($code > 0)?$code:0;
            if (isset($message) && !empty($message)) {
                if (isset($this->messages[$message]) && !empty($this->messages[$message]))
                    $response['message'] = $this->messages[$message];
                else
                    $response['message'] = $message;
            } else {
                $response['message'] = 'Success';
            }
            if ($object instanceOf stdClass) {
                $response['data'] = $object;
            } else if (is_array($object)) {
                $response['data'] = $object;
            } else {
                $data = json_decode($object->toJSON(), true);
                $temp = reset($data);
                if(is_array($temp))
                    $data = $temp;
                $response['data'] = $data;
            }
        } else {
            if (is_array($message)) {
                $response['code'] = $message[1];
                if (isset($this->messages[$message[0]]) && !empty($this->messages[$message[0]]))
                    $response['message'] = $this->messages[$message[0]];
                else
                    $response["message"] = $message[0];
            } else {
                $response['code'] = $code;
                if (isset($this->messages[$message]) && !empty($this->messages[$message]))
                    $response['message'] = $this->messages[$message];
                else
                    $response["message"] = $message;
            }
        }
        return $response;
    }

    public function validatePost($args, $paramsToCheck=null) {
        $response = $this->verifyRequiredParams($paramsToCheck);
        if ($response == 'Success') {
            $id = (isset($args[0]) && !empty($args[0]))?$args[0]:-1;
            if ($id > 0 && count($args) == 1) {
                return $this->prepareResponse('invalidUri', 1);
            }
            $requestObj = json_decode($this->request, true);
            if ($requestObj == null || (isset($requestObj["Id"]) && $requestObj["Id"] > 0)) {
                return $this->prepareResponse('invalidJSON', 1);
            }
            return true;
        }
        return $this->prepareResponse($response, 1, null);
    }

    public function validatePut($args, $idToCheck=null) {
        if ($idToCheck != null) {
            $id = $idToCheck;
        } else {
            $id = (isset($args[0]) && !empty($args[0]))?$args[0]:-1;
        }
        if ($id > 0) {
            if (empty($this->putData)) {
                return $this->prepareResponse('invalidJSON', 1);
            }
            if ($this->putData == null || empty($this->putData["id"])) {
                return $this->prepareResponse('jsonWithoutId', 1);
            }
            if (isset($this->putData["id"]) && $this->putData["id"] != $id) {
                return $this->prepareResponse('jsonIdMismatch', 1);
            }
            return true;
        }
        return $this->prepareResponse('invalidUri', 1);
    }

    public function get($args) {
        $id = (isset($args[0]) && !empty($args[0]))?$args[0]:-1;
        $filters = $this->getDefaultFilters();
        if ($id == "count"){
            $responseObject = $this->getService()->getCount($filters);
        } else if ($id < 0) {
            $responseObject = $this->getService()->getList($filters);
        } else {
            $responseObject = $this->getService()->get($id, $filters);
        }
        if ($responseObject){
            if (is_array($responseObject) && count($responseObject) == 2 && is_string($responseObject[0]) && is_numeric($responseObject[1])) {
                return $this->prepareResponse($responseObject[0], $responseObject[1]);
            } else {
                return $this->prepareResponse(null, null, $responseObject);
            }
        } else {
            return $this->prepareResponse('noDataFound', 1, null);
        }
        return $this->prepareResponse('invalidUri', 1, null);
    }

    public function create($args) {
        $response = $this->validatePost($args);
        if ($response === true) {
            $object = $this->getService()->create($this->request);
            if (is_array($object) && count($object) == 2 && is_string($object[0]) && is_numeric($object[1])) {
                return $this->prepareResponse($object[0], $object[1]);
            } else {
                return $this->prepareResponse(null, null, $object);
            }
        }
        return $response;
    }

    public function update($args) {
        $id = (isset($args[0]) && !empty($args[0]))?$args[0]:-1;
        $response = $this->validatePut($args);
        if ($response === true) {
            $response = $this->getService()->update($id, json_encode($this->putData));
            return $this->prepareResponse($response);
        }
        return $response;
    }

    public function delete($args) {
        $id = (isset($args[0]) && !empty($args[0]))?$args[0]:-1;
        if ($id > 0) {
            $response = $this->getService()->delete($id);
            $response = $this->prepareResponse($response);
        } else {
            $response = $this->prepareResponse('invalidUri', 1);
        }
        return $response;
    }

    public function checkUserAccess() {
        $this->role = "APPUSER";
        if (isset($this->customerToken)) {
            $authenticationService = new AuthenticationService;
            $user = $authenticationService->getUserByToken($this->customerToken);
            if ($user !== false) {
                if (isset($this->tenantKey)) {
                    $tenantDetail = $authenticationService->getTenantDetailByKey($this->tenantKey);
                } else {
                    throw new Exception("Valid key is required.");
                }
                if ($tenantDetail === false || $tenantDetail == null || $authenticationService->isUserBelongToTenant($user, $tenantDetail->tenantId) != true) {
                    throw new Exception("Unknown or Invalid tenant associated with user.");
                }
                $this->userId = $user->id;
                $this->tenantDetail = $tenantDetail;
                $permissions = $user->getUserPermissions($this->tenantDetail->tenantId);
                if ($permissions !== false) {
                    foreach ($permissions as $permission) {
                        if ($permission->entity == strtoupper($this->endpoint) && $permission->operation == strtoupper($this->method))
                            return true;
                    }
                }
            } else {
                throw new Exception("Token is Invalid or Expired.");
            }
        } else {
            throw new Exception("Valid token is required.");
        }
        return false;
    }

    public function checkTokenValidity() {
        $response = array('code'=>'401', 'message'=>'Invalid Token');
        if (isset($this->customerToken)) {
            $token = null;
            if (str_starts_with($this->customerToken, 'Bearer ')) {
                $token = str_replace('Bearer ', '', $this->customerToken);
            }
            $authenticationService = new AuthenticationService;
            $authentication = $authenticationService->getAuthenticationByToken($token);
            if ($authentication) {
                $this->dispenserId = $authentication->dispenserId;
                if ($authentication->expiredAt > date("Y-m-d H:i:s")) {
                    $response['message'] = "Success";
                    $response['code'] = "200";
                } else {
                    $response['message'] = "Token Expired";
                }
            }
        }
        return $response;
    }

    function DBVarConv($var) {
        if(is_array($var) || $var=='')
            return $var;
        else
            return addslashes(html_entity_decode($this->ReplaceSpecialChars($var)));
    }

    function ReplaceSpecialChars($text) {
        $return_text=$text;
        $str_find = array("’", "–", "��?;", "“", "� ��A", "•", "…", "�", "�", "�", "�", "©", "®",  "é", "î","","�");
        $str_repl = array("'", "-", "\"", "\"", "*", "*", "...", "'", "'", "\"", "\"", "&copy;", "&reg;", "&copy;", "&reg;","*",".");
        $return_text = str_replace($str_find, $str_repl, $return_text);
        $return_text = preg_replace('@([�])+@'," ", $return_text);
        $return_text = preg_replace('@([�])+@'," ", $return_text);
        $return_text = preg_replace('@([�])+@'," ", $return_text);
        $return_text = preg_replace('@([�])+@',"*", $return_text);
        $return_text = preg_replace('@([�])+@'," ", $return_text);
        $return_text = preg_replace('@([�])+@'," ", $return_text);
        $return_text = preg_replace('@([�])+@'," ", $return_text);
        $return_text = preg_replace('@([��])+@'," ", $return_text);
        $return_text = preg_replace('@([“])+@'," ", $return_text);
        $return_text = preg_replace('@([�])+@',"b", $return_text);
        $return_text = preg_replace('/^(\$\'_*%&#\/,.a-zA-Z0-9 !\@\?�����������������������������������������\n\r\f-;\:\"\[\])$/',"",$return_text);
        return $return_text;
    }

    public function validateEmail($str) {
        if (is_null($str)) {
            return false;
        }

        $emailChars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@.+-_~';
        $str = trim(strtolower($str));

        //no email can be less than five characters long
        if (strlen($str) < 5) {
            return false;
        }

        //if the @ and a . are consecutive, it is invalid
        if (strpos($str, '@.') !== false) {
            return false;
        }

        //if it contains a comma, semicolon, or space, it is invalid
        if (strpos($str, ',') !== false) {
            return false;
        }

        if (strpos($str, ';') !== false) {
            return false;
        }

        if (strpos($str, ' ') !== false) {
            return false;
        }

        //check for ..
        if (strpos($str, '..') !== false) {
            return false;
        }

        for ($i=0; $i<strlen($str); $i++) {
            $ch = substr($str, $i, 1);
            if (strpos($emailChars, $ch) === false) {
                return false;
            }
        }

        //if it doesn't have exactly 1 @ it is invalid
        $tmp = str_replace('@', '', $str);
        if (strlen($tmp) !== strlen($str)-1) {
            return false;
        }

        //if it ends in . it is invalid
        $ch = substr($str, strlen($str)-1, 1);
        if ($ch == '.') {
            return false;
        }

        //if it doesn't have at least 1 . after the @ it is invalid
        $tmp = substr($str, strpos($str, '@'));
        $foundDot = strpos($tmp, '.');

        if ($foundDot === false) {
            return false;        //anything else to check, add here        //check for restricted characters
        }

        $filteredEmail = filter_var($str, FILTER_VALIDATE_EMAIL);
        if ($filteredEmail != $str) {
            return false;
        }
        return true;
    }

    public function logApiCall($id, $response) {
        $url = "https://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
        $this->getService()->logApiCall($id, $url, $this->requestHeader, $this->request, $response);
    }
}
