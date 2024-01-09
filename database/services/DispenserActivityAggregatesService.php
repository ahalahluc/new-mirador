<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'DispenserActivityAggregates.php';

class DispenserActivityAggregatesService extends BaseService {

    public function getModel() {
        return 'DispenserActivityAggregates';
    }

    public function populateAgreegate($startDate, $endDate) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::populateAgreegate($startDate, $endDate);
        if ($message !== true) {
            $response['code'] = '500';
            $response['message'] = $message;
        }
        return $response;
    }

    public function getDailyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getDailyAgreegates($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getWeeklyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getWeeklyAgreegates($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getBiWeeklyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getBiWeeklyAgreegates($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getMonthlyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getMonthlyAgreegates($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getDailySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getDailySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getWeeklySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getWeeklySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getBiWeeklySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getBiWeeklySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getMonthlySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getMonthlySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getMissedOpportunitiesByUser($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getMissedOpportunitiesByUser($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }

    public function getSanitizationsByDispenser($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $response = array('code'=>200, 'message'=>'Success');
        $message = DispenserActivityAggregates::getSanitizationsByDispenser($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList);
        if ($message === false) {
            $response['code'] = '500';
            $response['message'] = $message;
        } else {
            $response['data'] = $message;
        }
        return $response;
    }
}
?>