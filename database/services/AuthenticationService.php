<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'Authentication.php';
include_once DB_MODEL.'Dispenser.php';
include_once DB_MODEL.'DispenserDetail.php';

class AuthenticationService extends BaseService {

    public function getModel() {
        return 'Authentication';
    }

    public function getDispenserByMac($macAddress) {
        return Dispenser::getDispenserByMac($macAddress);
    }

    public function getAuthenticationByToken($token) {
        return Authentication::getAuthenticationByToken($token);
    }

    public function getDispenserDetail($id) {
        return DispenserDetail::get($id);
    }

    public function getDispenserDetailByDispenserId($id) {
        return DispenserDetail::getByDispenserId($id);
    }

    public function getAuthenticationByDispenser($userId) {
        return Authentication::getAuthenticationByDispenser($userId);
    }

    public function getToken($macAddress, $secret) {
        $dispenser = $this->getDispenserByMac($macAddress);
        if ($dispenser) {
            $authentication = $this->getAuthenticationByDispenser($dispenser->id);
            if (!$authentication) {
                $token = bin2hex(random_bytes(64));
                $authentication = new Authentication;
                $authentication->dispenserId = $dispenser->id;
                $authentication->authToken = $token;
                $authentication->createdFrom = $macAddress;
                $authentication->save();
                $authentication = $this->getAuthenticationByDispenser($dispenser->id);
            }
            if ($authentication) {
                $dispenserDetail = $this->getDispenserDetailByDispenserId($dispenser->id);
                if (empty($dispenserDetail->deviceSecret) || $dispenserDetail->deviceSecret != $secret) {
                    $dispenserDetail->deviceSecret = $secret;
                    $dispenserDetail->save();
                    $dispenser->status = 'Approval Pending';
                }
                $dispenser->lastApiCallReceived = date('Y-m-d H:i:s');
                $dispenser->save();
                return array(
                    'dispenserId'=>$dispenser->id,
                    'access_token'=>$authentication->authToken,
                    'expires_in'=>strtotime($authentication->expiredAt) - time(),
                    "token_type"=>"Bearer"
                );
            }
        }
        return null;
    }
}
?>
