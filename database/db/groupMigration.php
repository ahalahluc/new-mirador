<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';

$newConn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

echo " ========================Update Dispenser Group========================== ".PHP_EOL;
$deviceNameQry = $newConn->query('select id, name, organization_id from dispenser where name is not null and (dispenser_group_id=0 OR dispenser_group_id is NULL) order by id asc');
$groupNameQry = 'select * from `dispenser_group` where UPPER(name)="';
$groupInsertQry = 'insert into `dispenser_group`(`name`, `description`, `organization_id`, `created_at`, `created_by`) values ';
$dispnerUpdateQry = 'update dispenser set dispenser_group_id=##group_id## where id=';
while ($deviceNameRes = $deviceNameQry->fetch_assoc()) {
    $updated = false;
    $deviceName = strtoupper($deviceNameRes['name']);
    $organizationId = strtoupper($deviceNameRes['organization_id']);
    echo $groupNameQry.$deviceName.'"'.PHP_EOL;
    $groupResult = $newConn->query($groupNameQry.$deviceName.'"');
    if ($groupResult != null) {
        $row = $groupResult->fetch_assoc();
        if ($row && !empty($row['id'])) {
            // Below two lines are repeated at next block but do not want to optimize
            $dispnerUpdateQryTemp = str_replace('##group_id##', $row['id'], $dispnerUpdateQry);
            echo 'Found Update=>'.$dispnerUpdateQryTemp.$deviceNameRes['id'].PHP_EOL;
            $result = $newConn->query($dispnerUpdateQryTemp.$deviceNameRes['id']);
            $updated = true;
        }
    }
    if (!$updated) {
        echo 'Not Found=>'.$groupInsertQry.'("'.$deviceName.'","'.$deviceName.'",'.$organizationId.',NOW(),0)'.PHP_EOL;
        $result = $newConn->query($groupInsertQry.'("'.$deviceName.'","'.$deviceName.'",'.$organizationId.',NOW(),0)');
        $group_id = $newConn->insert_id;
        $dispnerUpdateQryTemp = str_replace('##group_id##', $group_id, $dispnerUpdateQry);
        echo 'Update=>'.$dispnerUpdateQryTemp.$deviceNameRes['id'].PHP_EOL;
        $result = $newConn->query($dispnerUpdateQryTemp.$deviceNameRes['id']);
    }
}
echo " ========================End of Update Dispenser Group========================== ".PHP_EOL;
?>