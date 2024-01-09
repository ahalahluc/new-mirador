<?php
$downloadFile = false;
if (!empty($args[1])) {
    $con = DbUtil::connect();
    $qry = "SELECT * FROM asynchronous_download WHERE (created_at>='".gmdate('Y-m-d H:i:s')."' - INTERVAL 1 WEEK) AND guid_code='".$args[1]."'";
    if ($res = $con->query($qry)) {
        if ($rec = $res->fetch_assoc()) {
            $filePath = FILES."reports/".$rec['file_name'];
            $downloadFile = true;
        } else {
            header("Location: ".BASE_ADMIN);
            exit;
        }
        $con->close();
    } else {
        header("Location: ".BASE_ADMIN);
        exit;
    }
} else {
    $filePath = FILES."api_logs/".$_POST['apiLogFile'];
    $downloadFile = true;
}

if ($downloadFile) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename='.basename($filePath));
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filePath));
    flush();
    readfile($filePath);
}
?>
