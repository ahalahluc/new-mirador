<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once 'dbUtil.php';

class ModelUtil {

    public static function getClassName($tableName) {
        $className = false;
        if (isset($tableName) && !empty($tableName)) {
            $tableName = preg_replace('/[^A-Za-z0-9_]/', '', $tableName);
            $tableTokens = explode("_", $tableName);
            if (isset($tableTokens) && !empty($tableTokens)) {
                foreach ($tableTokens as $token) {
                    $className .= ucfirst($token);
                }
            }
        }
        return $className;
    }
}
?>
