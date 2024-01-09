<?php
require_once (SERVICE_DIR.'DispenserActivityAggregatesService.php');

class DispenserActivityAggregatesController extends BaseController {
    public $service = null;
    private static $REQUIRED_PARAMS = array('activityDate'=>'activity_date', 'organizationId'=>'organization_id');

    public function __construct($request) {
        parent::__construct($request);
        $this->service = new DispenserActivityAggregatesService();
    }

    public function getService () {
        return $this->service;
    }

    public function delete($args) {
        return $this->prepareResponse('operationNotSupported', 1, null);
    }

    public function update($args) {
        if (!empty($this->putData)) {
            unset($this->putData["role"]);
        }
        return parent::update($args);
    }

    public function getRequiredParams() {
        return self::$REQUIRED_PARAMS;
    }

    public function getDefaultFilters() {
        $filters = parent::getDefaultFilters();
        if (isset($this->request['id'])) {
            $filters['id'] = $this->DBVarConv($this->request['id']);
        }
        if (isset($this->request['activityDate'])) {
            $filters['activity_date'] = $this->DBVarConv($this->request['activityDate']);
        }
        if (isset($this->request['organizationId'])) {
            $filters['organization_id'] = $this->DBVarConv($this->request['organizationId']);
        }
        if (isset($this->request['dispenserId'])) {
            $filters['dispenser_id'] = $this->DBVarConv($this->request['dispenserId']);
        }
        if (isset($this->request['userId'])) {
            $filters['user_id'] = $this->DBVarConv($this->request['userId']);
        }
        if (isset($this->request['sanitization'])) {
            $filters['sanitization'] = $this->DBVarConv($this->request['sanitization']);
        }
        if (isset($this->request['missedOpportunity'])) {
            $filters['missed_opportunity'] = $this->DBVarConv($this->request['missedOpportunity']);
        }
        return $filters;
    }
}
?>
