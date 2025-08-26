<?php
if(empty($_GET['credentials'])){
    print_r($_GET);
    return;
}
if(!$_GET['credentials']['username'] == "pssladmin" || !$_GET['credentials']['password'] == "pssladmin"){
    print_r($_GET['credentials']);
    return;

}
if(empty($_GET['module'])){
    include __DIR__."/setupdb.php";
    if(!isset($_GET['core'])){
        $mds = scandir(__DIR__."/../../modules");
        foreach ($mds as $mdd) {
            if($mdd != "." && $mdd != ".."){
                $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
                $mddash = __DIR__."/../../modules/".$mdd."/setupdb.php";
                if(file_exists($mddash)){
                    include $mdconf;
                    include $mddash;
                }
            }
        }
    }
}else{
    $mds = scandir(__DIR__."/../../modules");
    foreach ($mds as $mdd) {
        if($mdd != "." && $mdd != ".." && $mdd == $_GET['module']){
            $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
            $mddash = __DIR__."/../../modules/".$mdd."/setupdb.php";
            if(file_exists($mddash)){
                // print_r($mdd);
                // print_r($mddash);
                require $mdconf;
                require_once $mddash;
            }
        }
    }
}
echo "done";

?>