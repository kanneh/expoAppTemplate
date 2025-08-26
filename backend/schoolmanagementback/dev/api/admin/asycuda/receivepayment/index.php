<?php
$error = "";
try {
    if($_SERVER['REQUEST_METHOD'] != "POST"){
        http_response_code(405);
        throw new Exception("Method not supported", 1);
    }
    if(empty($_POST)){
        // parse_str(file_get_contents("php://input"),$_POST);
        $_POST = json_decode(file_get_contents("php://input"),true);
    }
    require __DIR__."/../../../functions.php";
    require __DIR__."/../config.php";
    $mop = $_POST['mop'];
    $assinfo = $_POST['assinfo'];
    // throw new Exception(json_encode($_POST), 1);
    
    $receipt = receivePayment(new PDO($DRIVER,$DBUSER,$DBPASSWORD),$mop['receipt_number'],$assinfo['SYSAssNBR'],$mop['amount'],$mop["name"],$assinfo);
    if($receipt){
        header("Content-Type: application/pdf");
        echo $receipt;
        exit();
    }
    throw new Exception("Invalid receipt generated", 1);
} catch (\Throwable $th) {
    header("Content-Type: application/json");
    echo json_encode([
        "error"=>$th->getMessage()
    ],JSON_PRETTY_PRINT);
}
