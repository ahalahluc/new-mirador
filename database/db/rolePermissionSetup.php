<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';

$newConn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

echo 'Inserting permissions...'.PHP_EOL;

$newConn->query('insert into permission (entity, operation) values ("ADMINLOG","GET");');
$newConn->query('insert into permission (entity, operation) values ("APILOG","GET");');
$newConn->query('insert into permission (entity, operation) values ("DEPARTMENT","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DEPARTMENT","GET");');
$newConn->query('insert into permission (entity, operation) values ("DEPARTMENT","POST");');
$newConn->query('insert into permission (entity, operation) values ("DEPARTMENT","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSER","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSER","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSER","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSER","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERACTIVITYAGGREGATES","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERBATTERYHISTORY","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERBATTERYHISTORY","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERBATTERYHISTORY","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERBATTERYHISTORY","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERCONFIGURATION","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERCONFIGURATION","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERCONFIGURATION","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERCONFIGURATION","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERCONFIGURATIONUPDATELOG","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERCONFIGURATIONUPDATELOG","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERCONFIGURATIONUPDATELOG","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERCONFIGURATIONUPDATELOG","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERDETAIL","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERDETAIL","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERDETAIL","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERDETAIL","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSEREVENTHISTORY","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERGROUP","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERGROUP","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERGROUP","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERGROUP","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERHISTORY","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERHISTORY","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERHISTORY","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERHISTORY","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSEROFFLINEHISTORY","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSEROFFLINEHISTORY","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSEROFFLINEHISTORY","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSEROFFLINEHISTORY","PUT");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERS","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERSTATUS","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERTAGACTIVITY","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERTAGACTIVITY","GET");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERTAGACTIVITY","POST");');
$newConn->query('insert into permission (entity, operation) values ("DISPENSERTAGACTIVITY","PUT");');
$newConn->query('insert into permission (entity, operation) values ("EMAIL","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("EMAIL","GET");');
$newConn->query('insert into permission (entity, operation) values ("EMAIL","POST");');
$newConn->query('insert into permission (entity, operation) values ("EMAIL","PUT");');
$newConn->query('insert into permission (entity, operation) values ("EVENTS","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("EVENTS","GET");');
$newConn->query('insert into permission (entity, operation) values ("EVENTS","POST");');
$newConn->query('insert into permission (entity, operation) values ("EVENTS","PUT");');
$newConn->query('insert into permission (entity, operation) values ("FIRMWARE","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("FIRMWARE","GET");');
$newConn->query('insert into permission (entity, operation) values ("FIRMWARE","POST");');
$newConn->query('insert into permission (entity, operation) values ("FIRMWARE","PUT");');
$newConn->query('insert into permission (entity, operation) values ("MISSEDOPPORTUNITIES","GET");');
$newConn->query('insert into permission (entity, operation) values ("ORDER","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("ORDER","GET");');
$newConn->query('insert into permission (entity, operation) values ("ORDER","POST");');
$newConn->query('insert into permission (entity, operation) values ("ORDER","PUT");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATION","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATION","GET");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATION","POST");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATION","PUT");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATIONHIERARCHY","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATIONHIERARCHY","GET");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATIONHIERARCHY","POST");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATIONHIERARCHY","PUT");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATIONTYPE","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATIONTYPE","GET");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATIONTYPE","POST");');
$newConn->query('insert into permission (entity, operation) values ("ORGANIZATIONTYPE","PUT");');
$newConn->query('insert into permission (entity, operation) values ("PERMISSION","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("PERMISSION","GET");');
$newConn->query('insert into permission (entity, operation) values ("PERMISSION","POST");');
$newConn->query('insert into permission (entity, operation) values ("PERMISSION","PUT");');
$newConn->query('insert into permission (entity, operation) values ("PRODUCT","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("PRODUCT","GET");');
$newConn->query('insert into permission (entity, operation) values ("PRODUCT","POST");');
$newConn->query('insert into permission (entity, operation) values ("PRODUCT","PUT");');
$newConn->query('insert into permission (entity, operation) values ("RESETPASSWORD","GET");');
$newConn->query('insert into permission (entity, operation) values ("ROLE","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("ROLE","GET");');
$newConn->query('insert into permission (entity, operation) values ("ROLE","POST");');
$newConn->query('insert into permission (entity, operation) values ("ROLE","PUT");');
$newConn->query('insert into permission (entity, operation) values ("ROLEPERMISSION","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("ROLEPERMISSION","GET");');
$newConn->query('insert into permission (entity, operation) values ("ROLEPERMISSION","POST");');
$newConn->query('insert into permission (entity, operation) values ("ROLEPERMISSION","PUT");');
$newConn->query('insert into permission (entity, operation) values ("SANITIZATIONS","GET");');
$newConn->query('insert into permission (entity, operation) values ("STAFF","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("STAFF","GET");');
$newConn->query('insert into permission (entity, operation) values ("STAFF","POST");');
$newConn->query('insert into permission (entity, operation) values ("STAFF","PUT");');
$newConn->query('insert into permission (entity, operation) values ("STAFFPERFORMANCE","GET");');
$newConn->query('insert into permission (entity, operation) values ("TAG","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("TAG","GET");');
$newConn->query('insert into permission (entity, operation) values ("TAG","POST");');
$newConn->query('insert into permission (entity, operation) values ("TAG","PUT");');
$newConn->query('insert into permission (entity, operation) values ("TAGHISTORY","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("TAGHISTORY","GET");');
$newConn->query('insert into permission (entity, operation) values ("TAGHISTORY","POST");');
$newConn->query('insert into permission (entity, operation) values ("TAGHISTORY","PUT");');
$newConn->query('insert into permission (entity, operation) values ("TOTALEVENTS","GET");');
$newConn->query('insert into permission (entity, operation) values ("UNRESPONSIVEUSERS","GET");');
$newConn->query('insert into permission (entity, operation) values ("USER","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("USER","GET");');
$newConn->query('insert into permission (entity, operation) values ("USER","POST");');
$newConn->query('insert into permission (entity, operation) values ("USER","PUT");');
$newConn->query('insert into permission (entity, operation) values ("USERPROFILE","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("USERPROFILE","GET");');
$newConn->query('insert into permission (entity, operation) values ("USERPROFILE","POST");');
$newConn->query('insert into permission (entity, operation) values ("USERPROFILE","PUT");');
$newConn->query('insert into permission (entity, operation) values ("USERSNAPSHOT","GET");');
$newConn->query('insert into permission (entity, operation) values ("USERTOTALEVENTS","GET");');
$newConn->query('insert into permission (entity, operation) values ("USERTYPE","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("USERTYPE","GET");');
$newConn->query('insert into permission (entity, operation) values ("USERTYPE","POST");');
$newConn->query('insert into permission (entity, operation) values ("USERTYPE","PUT");');
$newConn->query('insert into permission (entity, operation) values ("WIFISETTING","DELETE");');
$newConn->query('insert into permission (entity, operation) values ("WIFISETTING","GET");');
$newConn->query('insert into permission (entity, operation) values ("WIFISETTING","POST");');
$newConn->query('insert into permission (entity, operation) values ("WIFISETTING","PUT");');

echo 'Inserting roles...'.PHP_EOL;

$newConn->query('insert into role (role, description) values ("System Administrator","System Administrator");');
$newConn->query('insert into role (role, description) values ("Mirador Administrator","Mirador Administrator");');
$newConn->query('insert into role (role, description) values ("Mirador Support","Mirador Support");');
$newConn->query('insert into role (role, description) values ("Organization Administrator","Organization Administrator");');
$newConn->query('insert into role (role, description) values ("Organization Supervisor","Organization Supervisor");');
$newConn->query('insert into role (role, description) values ("Staff User","Staff User");');

echo 'Inserting role permission mapping for System Administrator...'.PHP_EOL;

// Duplicate code, let that be as it is, its intentional

$permissions = $newConn->query('select * from permission');
$role = $newConn->query('select * from role where role="System Administrator"');
$roleRec = $role->fetch_assoc();
while ($permissionsRec = $permissions->fetch_assoc()) {
    $newConn->query('insert into role_permission (role_id, permission_id) values ('.$roleRec["id"].', '.$permissionsRec["id"].');');
}

echo 'Inserting role permission mapping for Mirador Administrator...'.PHP_EOL;

$permissions = $newConn->query('SELECT * FROM permission WHERE entity NOT IN ("DISPENSERTAGACTIVITY", "DISPENSERDETAIL", "DISPENSERHISTORY", "PERMISSION", "ROLE", "ROLEPERMISSION")');
$role = $newConn->query('select * from role where role="Mirador Administrator"');
$roleRec = $role->fetch_assoc();
while ($permissionsRec = $permissions->fetch_assoc()) {
    $newConn->query('insert into role_permission (role_id, permission_id) values ('.$roleRec["id"].', '.$permissionsRec["id"].');');
}

echo 'Inserting role permission mapping for Mirador Support...'.PHP_EOL;

$permissions = $newConn->query('SELECT * FROM permission WHERE entity NOT IN ("DISPENSERTAGACTIVITY", "DISPENSERDETAIL", "DISPENSERHISTORY", "PERMISSION", "ROLE", "ROLEPERMISSION") AND operation IN ("GET")');
$role = $newConn->query('select * from role where role="Mirador Support"');
$roleRec = $role->fetch_assoc();
while ($permissionsRec = $permissions->fetch_assoc()) {
    $newConn->query('insert into role_permission (role_id, permission_id) values ('.$roleRec["id"].', '.$permissionsRec["id"].');');
}

echo 'Inserting role permission mapping for Organization Administrator...'.PHP_EOL;

$permissions = $newConn->query('SELECT * FROM permission WHERE entity NOT IN ("DISPENSERTAGACTIVITY", "DISPENSERDETAIL", "DISPENSERHISTORY", "PERMISSION", "ROLE", "ROLEPERMISSION", "ADMINLOG", "APILOG", "DEPARTMENT", "DISPENSEROFFLINEHISTORY", "PRODUCT", "DISPENSERCONFIGURATION", "FIRMWARE", "ORGANIZATION", "ORGANIZATIONTYPE", "TAGHISTORY", "USERTYPE")');
$role = $newConn->query('select * from role where role="Organization Administrator"');
$roleRec = $role->fetch_assoc();
while ($permissionsRec = $permissions->fetch_assoc()) {
    $newConn->query('insert into role_permission (role_id, permission_id) values ('.$roleRec["id"].', '.$permissionsRec["id"].');');
}

echo 'Inserting role permission mapping for Organization Supervisor...'.PHP_EOL;

$permissions = $newConn->query('SELECT * FROM permission WHERE entity NOT IN ("DISPENSERTAGACTIVITY", "DISPENSERDETAIL", "DISPENSERHISTORY", "PERMISSION", "ROLE", "ROLEPERMISSION", "ADMINLOG", "APILOG", "DEPARTMENT", "DISPENSEROFFLINEHISTORY", "PRODUCT", "DISPENSERCONFIGURATION", "FIRMWARE", "ORGANIZATION", "ORGANIZATIONTYPE", "TAGHISTORY", "USERTYPE") AND operation IN ("GET")');
$role = $newConn->query('select * from role where role="Organization Supervisor"');
$roleRec = $role->fetch_assoc();
while ($permissionsRec = $permissions->fetch_assoc()) {
    $newConn->query('insert into role_permission (role_id, permission_id) values ('.$roleRec["id"].', '.$permissionsRec["id"].');');
}

echo 'Inserting role permission mapping for Staff User...'.PHP_EOL;

$permissions = $newConn->query('SELECT * FROM permission WHERE (entity IN ("USER", "USERPROFILE") AND operation IN ("PUT")) OR (entity IN ("USER", "USERPROFILE", "SANITIZATIONS", "USERSNAPSHOT", "USERTOTALEVENTS") AND operation IN ("GET"))');
$role = $newConn->query('select * from role where role="Staff User"');
$roleRec = $role->fetch_assoc();
while ($permissionsRec = $permissions->fetch_assoc()) {
    $newConn->query('insert into role_permission (role_id, permission_id) values ('.$roleRec["id"].', '.$permissionsRec["id"].');');
}

echo 'Completed setting permissions for basic roles'.PHP_EOL;
?>