<?php 
require __DIR__."/../../../functions.php";
$error=""; 
$res=[];
try {
    if($_SERVER['REQUEST_METHOD'] != "POST"){
        http_response_code(405);
        throw new Exception("Method not supported", 1);
    }
    $user = AuthGetUserInfo($jwt)[0];
    $res = getASYCUDAAssesmentInfo($_POST['ast_ser'],$_POST['ast_office'],$_POST['ast_nbr'],$_POST['ast_ayr'],$user);
} catch (Exception $e) {
    $error = $e->getMessage();
}
header("Content-Type: application/json");
if($error){
    $res['error'] = $error;
}
echo json_encode($res,JSON_PRETTY_PRINT);