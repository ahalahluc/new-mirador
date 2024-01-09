<?php
class CurlUtil {
    /**
     * Used to POST data given as array to given url
     * type and token are optional, possible values are like type=adminToken and $token contains the token
     */
    public static function callWithJsonPost($url, $data, $type=null, $token=null) {
        $response = new Response;
        $response->code = 0;
        $response->message = "SUCCESS";
        try {
            $data_string = json_encode($data);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            if ($type != null && $token != null) {
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    'Content-Type: application/json',
                    'Content-Length: '.strlen($data_string),
                    $type.': '.$token)
                );
            } else {
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    'Content-Type: application/json',
                    'Content-Length: '.strlen($data_string))
                );
            }
            $res = curl_exec($ch);
            if ($res !== false) {
                $result = json_decode($res);
                $response->code = $result->code;
                $response->message = $result->message;
            }
            $http_response_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($http_response_code != 200) {
                $response->code = 1;
                $response->message = "Request failed with error code:".$http_response_code;
            }
        } catch(Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "Error: ".$e->getMessage();
        }
        return json_encode($response);
    }

    /**
     * Used to make a POST call to given url
     * type and token are optional, possible values are like type=adminToken and $token contains the token
     */
    public static function callNoJsonPost($url, $type=null, $token=null) {
        $response = new Response;
        $response->code = 0;
        $response->message = "SUCCESS";
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            if ($type != null && $token != null) {
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    'Content-Type: application/json',
                    $type.': '.$token)
                );
            } else {
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    'Content-Type: application/json')
                );
            }
            $res = curl_exec($ch);
            if ($res !== false) {
                $result = json_decode($res);
                $response->code = $result->code;
                $response->message = $result->message;
            }
            $http_response_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($http_response_code != 200) {
                $response->code = 1;
                $response->message = "Request failed with error code:".$http_response_code;
            }
        } catch(Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "Error: ".$e->getMessage();
        }
        return json_encode($response);
    }
}
?>
