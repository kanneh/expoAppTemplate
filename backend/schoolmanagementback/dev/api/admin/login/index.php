<?php
try {
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        // Read the raw JSON data from the request body
        $json_data = file_get_contents('php://input');

        // Decode the JSON data into a PHP associative array
        $request_data = json_decode($json_data, true);

        if(empty($_POST)) {
            $_POST = $request_data;
        }
        $_POST['password'] = hashPassword($_POST['password']);
        $apiuser = $apiRep->getByUsernameAndPassword($_POST['username'],$_POST['password']);
        if(!$apiuser){
            http_response_code(401);
            throw new Exception("Invalid Credentials=>".$_POST['username'].":".$_POST['password'], 1);
        }
        $token = AuthGenerateToken($_POST['username'],$_POST['password'],time()+3600,$apiuser);
        http_response_code(200);
        echo json_encode([
            "token"=>$token
        ]);
    }else{
        http_response_code(405);
        throw new Exception("Method not supported", 1);
        
    }
} catch (\Throwable $th) {
    header("Content-Type: application/json");
    echo json_encode([
        "error"=>$th->getMessage()
    ]);
}