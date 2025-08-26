<?php
$requesturi = $_SERVER['REQUEST_URI'];
$requesturi1 = strtok($requesturi,"?");

if(str_starts_with($requesturi1,"/prod/")){
    if(str_contains($requesturi1,"/prd/")){
        require __DIR__.str_replace("/prd/","/modules/",$requesturi1);
    }else if(str_contains($requesturi1,"/modules/")){
        http_response_code(403);
    }else{
        return false;
    }
}elseif(str_starts_with($requesturi1,"/dev/")){
    require "dev/index.php";
}else{
    return false;
}