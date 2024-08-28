<?php
include_once 'conf/config.php';
session_destroy();
header("Location: ".BASE_ADMIN."login");
exit();
?>
