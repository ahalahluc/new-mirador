<?php
require_once (SERVICE_DIR.'DispenserActivityAggregatesService.php');

class AggregateController extends BaseController {
    public $service = null;
    private static $REQUIRED_PARAMS = array();

    public function __construct($request) {
        parent::__construct($request);
        $this->service = new DispenserActivityAggregatesService();
    }

    public function getService () {
        return $this->service;
    }

    public function aggregate($args) {
        $result = array('code'=>404, 'message'=>'Not Found');
        $id = (!empty($args[2]))?$args[2]:((!empty($args[1]))?$args[1]:(!empty($args[0])?$args[0]:-1));
        $dateRange = json_decode((!empty($this->request))?$this->request:array());
        $startDate = (!empty($dateRange) && !empty($dateRange->start_date))?$dateRange->start_date:'';
        $endDate = (!empty($dateRange) && !empty($dateRange->end_date))?$dateRange->end_date:(!empty($startDate)?$startDate:'');
        $organizationIdsList = (!empty($dateRange) && !empty($dateRange->organization_ids))?$dateRange->organization_ids:null;
        $dispenserIdsList = (!empty($dateRange) && !empty($dateRange->dispenser_ids))?$dateRange->dispenser_ids:null;
        $userIdsList = (!empty($dateRange) && !empty($dateRange->user_ids))?$dateRange->user_ids:null;
        if ($id == 'populateDispenserTagAggregate') {
            if (!empty($startDate))
                $result = $this->getService()->populateAgreegate($startDate, $endDate);
            else {
                $result['code'] = '401';
                $result['message'] = 'start_date and/or end_date is not provided';
            }
        } else if ($id == 'dailyAggregates'){
            $result = $this->getService()->getDailyAgreegates($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'weeklyAggregates'){
            $result = $this->getService()->getWeeklyAgreegates($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'biweeklyAggregates'){
            $result = $this->getService()->getBiWeeklyAgreegates($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'monthlyAggregates'){
            $result = $this->getService()->getMonthlyAgreegates($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'dailySanitizations'){
            $result = $this->getService()->getDailySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'weeklySanitizations'){
            $result = $this->getService()->getWeeklySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'biweeklySanitizations'){
            $result = $this->getService()->getBiWeeklySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'monthlySanitizations'){
            $result = $this->getService()->getMonthlySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'missedOpportunitiesByUser'){
            $result = $this->getService()->getMissedOpportunitiesByUser($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        } else if ($id == 'sanitizationsByDispenser'){
            $result = $this->getService()->getSanitizationsByDispenser($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        }
        return $result;
    }

    public function getDefaultFilters() {
        return parent::getDefaultFilters();
    }
}
?>
