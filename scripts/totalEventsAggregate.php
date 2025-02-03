<?php
ini_set('memory_limit', '-1');
include_once dirname(dirname(__FILE__)).'/admin/conf/config.php';
include_once(UTIL.'/dbUtil.php');
$currentDate = date('Y-m-d H:i:s');

$con = DbUtil::connect();
$sql = "SELECT dispenser.name AS dispenser_name, dta.dispenser_id, dispenser_group.name AS dispenser_group_name, dta.dispenser_group_id, ";
$sql .= "dta.organization_id, organization.name AS organization_name, MONTH(dta.created_at) AS month_number, YEAR(dta.created_at) AS year, ";
$sql .= "CASE WHEN liquid_threshold.dispenser_type=1 THEN 'Soap' ELSE 'Sanitizer' END AS dispenser_type, ";
//$sql .= "(count(dta.id)*2) as total_events ";
$sql .= "SUM(CASE WHEN dta.user_id IS NOT NULL AND uod.organization_id=dta.organization_id AND ((dta.entry_compliant=1 AND dta.dispenser_compliant_events in (1,3)) or (dta.exit_compliant=1 AND dta.dispenser_compliant_events in (2,3))) THEN 1 ELSE 0 END) AS comliantEvents, ";
$sql .= "SUM(CASE WHEN dta.user_id IS NOT NULL AND uod.organization_id=dta.organization_id AND ((dta.entry_compliant=0 AND dta.dispenser_compliant_events in (1,3)) or (dta.exit_compliant=0 AND dta.dispenser_compliant_events in (2,3))) THEN 1 ELSE 0 END) AS missedOpportunitiesEvents, ";
$sql .= "SUM(CASE WHEN (dta.user_id IS NULL OR (dta.user_id IS NOT NULL AND uod.organization_id!=dta.organization_id)) THEN 1 ELSE 0 END) AS untaggedEvents ";
$sql .= "FROM `dispenser_tag_activity` dta LEFT JOIN dispenser ON dispenser.id=dta.dispenser_id ";
$sql .= "LEFT JOIN dispenser_group ON dispenser_group.id=dta.dispenser_group_id ";
$sql .= "LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id ";
$sql .= "LEFT JOIN organization ON organization.id=dta.organization_id ";
$sql .= "LEFT JOIN user_organization_department uod ON uod.user_id=dta.user_id ";
$sql .= "WHERE dta.modified_at IS NOT NULL ";
$sql .= "group by dta.dispenser_id, dta.dispenser_group_id, month_number, year, liquid_threshold.dispenser_type, dta.organization_id ";
$sql .= "order by month_number asc, year asc";
//echo $sql; exit;
$cnt = 0;
if ($res = $con->query($sql)) {
    while ($rec = $res->fetch_assoc()) {
        $cnt++;
        //echo "<pre>".print_r($rec, true)."</pre>";
        $date = date("Y-m-t", strtotime($rec['year'].'-'.$rec['month_number'].'-01'));
        $totalEvents = $rec['comliantEvents']+$rec['missedOpportunitiesEvents']+$rec['untaggedEvents'];
        $insQry = "INSERT INTO total_events_aggregates SET `dispenser_id`='".$rec['dispenser_id']."', `dispenser_name`='".mysqli_real_escape_string($con, $rec['dispenser_name'])."', ";
        $insQry .= "`dispenser_group_id`='".$rec['dispenser_group_id']."', `dispenser_group_name`='".mysqli_real_escape_string($con, $rec['dispenser_group_name'])."', ";
        $insQry .= "`organization_id`='".$rec['organization_id']."', `organization_name`='".mysqli_real_escape_string($con, $rec['organization_name'])."', `dispenser_type`='".$rec['dispenser_type']."', ";
        $insQry .= "`month_last_date`='".$date."', `total_events`='".$totalEvents."'";
        echo $insQry;
        if ($con->query($insQry)) {
            echo " - success".PHP_EOL.PHP_EOL;
        } else {
            echo " - not success".PHP_EOL.PHP_EOL;
        }
    }
}
echo "Total Rec: ".$cnt.PHP_EOL;
echo "Total events aggregate Script Run Successfully - ".$currentDate.PHP_EOL;
?>
