<?php
ini_set('memory_limit', '-1');
include_once dirname(dirname(__FILE__)).'/admin/conf/config.php';
include_once(MODEL.'BaseModel.php');
include_once(MODEL.'DispenserActivityAggregates.php');

$currentDate = gmdate('Y-m-d', strtotime("-1 days"));

$response = DispenserActivityAggregates::populateAgreegate($currentDate, $currentDate);
?>
