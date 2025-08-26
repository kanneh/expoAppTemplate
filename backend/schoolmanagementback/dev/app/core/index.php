<?php
$requesturi1 = str_replace(BASEURL,"",$requesturi);
if($requesturi1 == "/" || $requesturi1 == ""){
    if($coreconfig['landing']){
        $requesturi1="landing/index.php";
    }else{
        $requesturi1="account/login.php";
    }
}else{
    $requesturi1 = str_replace("/core/","",$requesturi1);
    if(str_ends_with($requesturi1,"/")){
        $requesturi1.="index.php";
    }
}
// if(!file_exists(__DIR__.$requesturi1)){
//     header("location: ".getCoreUrl("404.php"));
//     exit();
// }
require $requesturi1;