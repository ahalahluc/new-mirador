<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
ini_set('max_execution_time', 300);

class DbUtil {

    function __construct() {
    }

    /**
     * Creates new database connection
     * @return database connection handler
     */
    public static function connect() {
        $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }
        return $conn;
    }

    public static function getSelectResult($conn, $sql) {
        //echo("<br/>sql = ".$sql."\n");
        $result = $conn->query($sql);
        //echo("<br/>error = ".$conn->error."\n");
        mysqli_close($conn);
        return $result;
    }

    public static function insertRecord($conn, $sql) {
        //echo("<br/>sql = ".$sql."\n");
        $result = $conn->query($sql);
        //echo("<br/>error = ".$conn->error."\n");
        if ($conn->error || !$result) {
            return false;
        } else {
            return true;
        }
    }
    
    public static function deleteRecord($conn, $sql) {
        //echo("<br/>sql = ".$sql."<BR>");
        $result = $conn->query($sql);
        //echo("<br/>error = ".$conn->error."<BR>");
        if ($conn->error || !$result) {
            return false;
        } else {
            return true;
        }
    }

    public static function getSqlConditionOperator($sql) {
        if (strpos($sql, "WHERE") !== false || strpos($sql, "where") !== false) {
            return ' and ';
        } else {
            return ' where ';
        }
    }
}
?>
