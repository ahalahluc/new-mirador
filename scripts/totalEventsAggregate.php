<?php
ini_set('memory_limit', '-1');
include_once dirname(dirname(__FILE__)).'/admin/conf/config.php';
include_once(UTIL.'/dbUtil.php');
$currentDate = date('Y-m-d H:i:s');

$con = DbUtil::connect();
$sql = "SELECT dispenser.name AS dispenser_name, dta.dispenser_id, dispenser_group.name AS dispenser_group_name, dta.dispenser_group_id, ";
$sql .= "dta.organization_id, organization.name AS organization_name, MONTH(dta.created_at) AS month_number, YEAR(dta.created_at) AS year, ";
$sql .= "CASE WHEN liquid_threshold.dispenser_type=1 THEN 'Soap' ELSE 'Sanitizer' END AS dispenser_type, ";
$sql .= "(count(dta.id)*2) as total_events ";
$sql .= "FROM `dispenser_tag_activity` dta LEFT JOIN dispenser ON dispenser.id=dta.dispenser_id ";
$sql .= "LEFT JOIN dispenser_group ON dispenser_group.id=dta.dispenser_group_id ";
$sql .= "LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id ";
$sql .= "LEFT JOIN organization ON organization.id=dta.organization_id ";
$sql .= "WHERE dta.modified_at IS NOT NULL ";
$sql .= "group by dta.dispenser_group_id, month_number, year, liquid_threshold.dispenser_type, dta.organization_id ";
$sql .= "order by month_number asc, year asc";

$cnt = 0;
if ($res = $con->query($sql)) {
    while ($rec = $res->fetch_assoc()) {
        $cnt++;
        //echo "<pre>".print_r($rec, true)."</pre>";
        $date = date("Y-m-t", strtotime($rec['year'].'-'.$rec['month_number'].'-01'));
        $insQry = "INSERT INTO total_events_aggregates SET `dispenser_id`='".$rec['dispenser_id']."', `dispenser_name`='".mysqli_real_escape_string($con, $rec['dispenser_name'])."', ";
        $insQry .= "`dispenser_group_id`='".$rec['dispenser_group_id']."', `dispenser_group_name`='".mysqli_real_escape_string($con, $rec['dispenser_group_name'])."', ";
        $insQry .= "`organization_id`='".$rec['organization_id']."', `organization_name`='".mysqli_real_escape_string($con, $rec['organization_name'])."', `dispenser_type`='".$rec['dispenser_type']."', ";
        $insQry .= "`month_last_date`='".$date."', `total_events`='".$rec['total_events']."'";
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
