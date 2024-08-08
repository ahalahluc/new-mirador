<?php
ini_set('memory_limit', '-1');
include_once dirname(dirname(__FILE__)).'/admin/conf/config.php';
include_once(UTIL.'/dbUtil.php');

$con = DbUtil::connect();
$updateRecords = array();
$currentDate = date("Y-m-d H:i:s");
$dateTime = date("Y-m-d H:i:s", strtotime("-1 days"));
$sql = "select dispenser_tag_activity.*, organization.exit_compliant_duration from dispenser_tag_activity";
$sql .= " LEFT JOIN organization ON organization.id=dispenser_tag_activity.organization_id";
$sql .= " where dispenser_tag_activity.last_updated_at<='".$dateTime."' and dispenser_tag_activity.modified_at is null";
if ($res = $con->query($sql)) {
    while ($rec = $res->fetch_assoc()) {
        $checkoutTime = $rec['last_updated_at'];
        $exitCompliant = 0;
        $exitCompliantDuration = 10;
        if (!empty($rec['exit_compliant_duration'])) {
            $exitCompliantDuration = $rec['exit_compliant_duration'];
        }
        if (!empty($rec['tag_id'])) {
            $sanitizationCompliantTime = date("Y-m-d H:i:s", strtotime("-".$exitCompliantDuration." seconds", strtotime($checkoutTime)));
            $sql = "select id from dispenser_tag_activity where tag_id=".$rec['tag_id']." and sanitized_at>'".$sanitizationCompliantTime."'";
            $result = $con->query($sql);
            if ($result->num_rows > 0) {
                $exitCompliant = 1;
            }
        }
        $updateRecords[$rec['id']] = array('organization_id'=>$rec['organization_id'], 'dispenser_id'=>$rec['dispenser_id'], 'tag_id'=>$rec['tag_id'],
            'dispenser_group_id'=>$rec['dispenser_group_id'], 'exit_compliant'=>$exitCompliant, 'is_dispenser_hallway'=>$rec['is_dispenser_hallway'],
            'dispenser_compliant_events'=>$rec['dispenser_compliant_events'], 'rssi'=>$rec['last_seen_rssi'], 'date_time'=>$checkoutTime);
    }
}
if (!empty($updateRecords)) {
    foreach ($updateRecords as $id=>$data) {
        $sql = "update dispenser_tag_activity set exit_compliant=".$data['exit_compliant'].", modified_at='".$data['date_time']."' where id=".$id;
        $con->query($sql);
        $sql = "insert into tag_history set event='Check Out', organization_id=".$data['organization_id'].", dispenser_id=".$data['dispenser_id'].", ";
        $sql .= "tag_id=".$data['tag_id'].", dispenser_group_id=".$data['dispenser_group_id'].", is_compliant=".$data['exit_compliant'].", ";
        $sql .= "dispenser_compliant_events=".$data['dispenser_compliant_events'].", tag_rssi='".$data['rssi']."', created_at='".$data['date_time']."', is_dispenser_hallway=".$data['is_dispenser_hallway'];
        $con->query($sql);
    }
}
echo "Checkout Tag Script Run Successfully - ".$currentDate.PHP_EOL;
?>
