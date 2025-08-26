<?php
error_reporting(E_ERROR);
session_start();
require_once __DIR__."/../vendor/autoload.php";
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__."/app/core/");
$dotenv->load();
require "app/config.php";
require "app/core/ocidb.php";
$requesturi = $_SERVER['REQUEST_URI'];
$requesturi = strtok($requesturi,"?");
$requesturi1 = str_replace(BASEURL,"",$requesturi);
// print_r($_ENV);
// print_r($_SERVER);
// unset($_SESSION['appuser']);
// session_destroy();
// session_unset();
if(str_contains($requesturi1,"/app/")){
    require "app/functions.php";
    require_once "app/appuser.php";
    $coreconfig = include("app/core/config.php");
    $coredb= new PDO($coreconfig["db"], $coreconfig["username"], $coreconfig["password"]);
    $appRep = new AppUsersRepository($coredb);
    $currentUser=$appRep->readFrom([
        "roles"=>[]
    ]);
    if(isset($_SESSION['appuser'])){
        $currentUser = $appRep->readFrom(json_decode($_SESSION['appuser'],true));
    }

    $requesturi1 = str_replace("/app/",__DIR__."/app/modules/",$requesturi1);
    if(str_ends_with($requesturi1,"/")){
        $requesturi1.="index.php";
    }
    if(file_exists($requesturi1)){
        if(isset($_GET['page_direct'])){
            require $requesturi1;
        }else{
            $content = $requesturi1;
            require "app/core/dashboard/authenticatedlayout.php";
        }
    }else{
        header("location: ".getCoreUrl("404.php"));
        exit();
    }
}
elseif(str_contains($requesturi1,"/api/")){
    $ALLOWED_ORIGINS = [
        "http://localhost:8081",
    ];
    try {
        header("Access-Control-Allow-Origin: ".implode(",", $ALLOWED_ORIGINS));
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, xclient");
        header("Access-Control-Allow-Credentials: true");
        if($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            // Handle preflight request
            http_response_code(204);
            exit();
        }
        require "app/functions.php";
        require_once "api/apiuser.php";
        $coreconfig = include("app/core/config.php");
        $coredb= new PDO($coreconfig["db"], $coreconfig["username"], $coreconfig["password"]);
        $apiRep = new ApiUsersRepository($coredb);
        
        if(str_contains($requesturi1,"/api/admin/login")){
            $requesturi1="api/admin/login/index.php";
            if(file_exists(__DIR__."/".$requesturi1)){
                require $requesturi1;
            }else{
                http_response_code(404);
                throw new Exception($requesturi1." does not exist", 1);
            }
        }else{
            $jwt = AuthGetToken();
            if(AuthIsValid($jwt)){
                $requesturi1 = str_replace("/api/","api/",$requesturi1);
                $requesturi1 .= "/index.php";
                require $requesturi1;
            }else{
                http_response_code(401);
                throw new Exception("A001: Invalid Authentication used =>".$jwt, 1);
            }
        }
        
    } catch (\Throwable $th) {
        header("Content-Type: application/json");
        echo json_encode([
            "error"=>$th->getMessage()
        ]);
    }
    
}
else{
    require "app/functions.php";
    require_once "app/appuser.php";
    $coreconfig = include("app/core/config.php");
    $db= new PDO($coreconfig["db"], $coreconfig["username"], $coreconfig["password"]);
    $appRep = new AppUsersRepository($db);
    // echo $requesturi1." does not contain app";
    // exit();
    $currentUser=$appRep->readFrom([
        "roles"=>[]
    ]);
    if(isset($_SESSION['appuser'])){
        $currentUser = $appRep->readFrom(json_decode($_SESSION['appuser'],true));
    }
    if($requesturi1 == "/" || $requesturi1 == "" || str_starts_with($requesturi1,"/core/")){
        $requesturi1="app/core/index.php";
    }
    if(str_ends_with($requesturi1,"/")){
        $requesturi1.="index.php";
    }
    if(file_exists(__DIR__."/".$requesturi1)){
        require __DIR__."/".$requesturi1;
    }else{
        if(!file_exists($requesturi1)){
            header("location: ".getCoreUrl("404.php"));
            exit();
        }
    }
}

