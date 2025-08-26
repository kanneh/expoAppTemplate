<?php
function dispatchEvent($event,$data){
    $mds = scandir(__DIR__."/modules");
    foreach ($mds as $mdd) {
        if($mdd != "." && $mdd != ".."){
            $mdconf = __DIR__."/modules/".$mdd."/config.php";
            $mddash = __DIR__."/modules/".$mdd."/evt/".$event.".php";
            if(file_exists($mddash)){
                $modDir = __DIR__."/modules/".$mdd;
                // print_r($modDir);
                // exit();
                include $mdconf;
                include $mddash;
            }
        }
    }
}
function csrValue(): string{
    $arr = bin2hex(random_bytes(35));
    $_SESSION['APPCRF'] = $arr;
    return $arr;
}
function crf(){
    echo "<input type='hidden' name='crf' value='".csrValue()."' />";
}
function getAppUrl($url){
    return BASEURL.$url;
}
function getCoreUrl($url){
    return BASEURL."/core/".$url;
}
function getCoreFile($file){
    return __DIR__."/core/".$file;
}
function getModulePath($module){
    return __DIR__."/modules/".$module;
}
function getModuleFile($module, $file){
    return getModulePath($module) ."/". $file;
}
function getModuleUrl($url,$dr = ''){
    if($dr){
        require $dr."config.php";
    }else{
        global $MODULE;
    }
    return BASEURL."/app/".$MODULE."/".$url;
}
function getAbsoluteURL($relativeUrl){
    return BASEHTTPURL.$relativeUrl;
}
function AuthOwns($data){
    $add=json_decode(AuthGetAdded(AuthGetToken()),true);
    return in_array($data, $add['own']) || AuthIsAdmin(AuthGetToken());
}

function AuthModifies($data){
    $add=json_decode(AuthGetAdded(AuthGetToken()),true);
    return in_array($data, $add['modify']) || AuthOwns($data);
}

function AuthAccess($data){
    $add=json_decode(AuthGetAdded(AuthGetToken()),true);
    //print_r(json_decode($add['access']));
    return in_array($data, $add['access']) || AuthModifies($data);
}

function array_to_xml( $data, &$xml_data ) {
    foreach( $data as $key => $value ) {
        if( is_array($value) ) {
            if( is_numeric($key) ){
                $key = 'item'; //dealing with <0/>..<n/> issues
            }
            $subnode = $xml_data->addChild($key);
            array_to_xml($value, $subnode);
        } else {
            $xml_data->addChild("$key",htmlspecialchars("$value"));
        }
     }
}


function hashPassword($pass){
    return md5(hash("sha256", md5($pass)."IHD")."DEV");
}

function AuthGetApiKey($username,$pass){
    return base64_encode(base64_encode($username)."=>".base64_encode(hashPassword($pass)));
}

function AuthGenerateToken($username, $password,$exp,$msecret=null) {
    global $db;

    $username_encoded = AuthToBase64($username);
    
    $password_encoded = AuthToBase64($password);

    $exp_encode=AuthToBase64($exp);

    if(!$msecret){
        return false;
    }
    $secret=$msecret->apikey;
    
    $signature = hash_hmac('SHA256', "$username_encoded.$password_encoded.$exp_encode", $secret, true);
    $signature_encoded = AuthToBase64($signature);
    $secret_encoded=AuthToBase64($secret);
    $msecret_encoded=AuthToBase64(json_encode($msecret));
    
    $jwt = "$username_encoded.$password_encoded.$signature_encoded.$exp_encode.$secret_encoded.$msecret_encoded";
    
    return $jwt;
}

function AuthIsAdmin($jwt) {
    // split the jwt
    $tokenParts = explode('.', $jwt);
    
    return $tokenParts[0] === AuthToBase64("admin");
}

function AuthGetUser($jwt) {
    // split the jwt
    $tokenParts = explode('.', $jwt);
    
    return base64_decode($tokenParts[0]);
}

function AuthGetUserInfo($jwt) {
    // split the jwt
    $tokenParts = explode('.', $jwt);
    
    return array(base64_decode($tokenParts[0]),base64_decode($tokenParts[1]),base64_decode($tokenParts[4]));
}

function AuthGetAdded($jwt) {
    // split the jwt
    $tokenParts = explode('.', $jwt);
    
    return base64_decode($tokenParts[5]);
}

function AuthIsValid($jwt) {
    global $apiRep;
    if(!$jwt) {
        // echo "No jwt";
        return false;
    }
    $tokenParts = explode('.', $jwt);
    if(count($tokenParts)!==6){
        // echo "token length varies ".count($tokenParts);
        return false;
    }
    $userin=AuthGetUserInfo($jwt);

    $msecret=$apiRep->getByUsernameAndPassword($userin[0],$userin[1]);
    if(empty($msecret) || $msecret->apikey != $userin[2]){
        // echo "Auth failed";
        return false;
    }
    $header = base64_decode($tokenParts[0]);
    $payload = base64_decode($tokenParts[1]);
    $signature_provided = $tokenParts[2];
    $expiration= base64_decode($tokenParts[3]);
    $secret= base64_decode($tokenParts[4]);

    // check the expiration time - note this will cause an error if there is no 'exp' claim in the jwt
    //$expiration = json_decode($payload)->exp;
    if(($expiration - time()) < 0){
        // echo "Expired";
        return false;
    }

    // build a signature based on the header and payload using the secret
    $base64_url_header = AuthToBase64($header);
    $base64_url_payload = AuthToBase64($payload);
    $base64_url_exp = AuthToBase64($expiration);
    $signature = hash_hmac('SHA256', $base64_url_header . "." . $base64_url_payload.".".$base64_url_exp, $secret, true);
    $base64_url_signature = AuthToBase64($signature);

    // verify it matches the signature provided in the jwt
    if($base64_url_signature === $signature_provided){
        return true;
    }
    // echo "did not match";
    return false;
}

function AuthToBase64($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}


function AuthGetToken() {
    $headers = AuthGetHeader();
    
    // HEADER: Get the access token from the header
    if (!empty($headers)) {
        if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
            return $matches[1];
        }
    }
    return null;
}

function AuthGetBasicToken() {
    $headers = AuthGetHeader();
    
    // HEADER: Get the access token from the header
    if (!empty($headers)) {
        // print_r($headers);
        // exit;
        if (preg_match('/Basic\s(\S+)/', $headers, $matches)) {
            return $matches[1];
        }
    }
    return null;
}

function AuthGetHeader(){
    $headers = null;
    // print_r($_SERVER);
    // exit;
    if (isset($_SERVER['Authorization'])) {
        $headers = trim($_SERVER["Authorization"]);
    } else if (isset($_SERVER['HTTP_AUTHORIZATION'])) { //Nginx or fast CGI
        $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
    } else if (isset($_SERVER['HTTP_XAPPAUTH'])) { //Nginx or fast CGI
        $headers = trim($_SERVER["HTTP_XAPPAUTH"]);
    } else if (isset($_SERVER['XAPPAUTH'])) { //Nginx or fast CGI
        $headers = trim($_SERVER["XAPPAUTH"]);
    } else if (function_exists('apache_request_headers')) {
        $requestHeaders = apache_request_headers();
        // Server-side fix for bug in old Android versions (a nice side-effect of this fix means we don't care about capitalization for Authorization)
        $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
        //print_r($requestHeaders);
        if (isset($requestHeaders['Authorization'])) {
            $headers = trim($requestHeaders['Authorization']);
        }
    }
    
    return $headers;
}