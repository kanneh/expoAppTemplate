<?php
// print_r($coreconfig);
$coredb= new PDO($coreconfig["db"], $coreconfig["username"], $coreconfig["password"]);

$coredb->exec("DROP TABLE IF EXISTS `appusers`");
$coredb->exec("DROP TABLE IF EXISTS `apiusers`");

$coredb->exec("CREATE TABLE `appusers` (
	`id` INT(10) NOT NULL AUTO_INCREMENT,
	`username` VARCHAR(50) NULL DEFAULT NULL,
	`password` VARCHAR(255) NULL DEFAULT NULL,
	`fullname` VARCHAR(200) NULL DEFAULT NULL,
	`roles` TEXT NULL DEFAULT NULL,
	`email` VARCHAR(55) NULL DEFAULT NULL,
	`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	`status` ENUM('active','inactive') NULL DEFAULT 'active',	
	PRIMARY KEY (`id`) USING BTREE,
	UNIQUE INDEX `username` (`username`) USING BTREE
)");
$roles = include(__DIR__."/roles.php");
if(!$roles){
    $roles = [];
}
$mds = scandir(__DIR__."/../../modules");
foreach ($mds as $mdd) {
    if($mdd != "." && $mdd != ".."){
        $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
        $mddash = __DIR__."/../../modules/".$mdd."/roles.php";
        if(file_exists($mddash)){
            include $mdconf;
            $mdroles = include($mddash);
            foreach($mdroles as $role){
                if(isset($role['text']) || isset($role['value'])) {
                    $role['text'] = $role['text']??$role['value'];
                    $role['value'] = $role['value']??$role['text'];
                    $roles[] = $role;
                }
            }
        }
    }
}
$roles = array_map(function($role){
	return $role['value']??$role['text'];
},$roles);
$coredb->exec("INSERT INTO appusers (username,password,fullname,email,roles) VALUES ('admin','63ad82ed479d975b05f5f12067fc2937','Administrator','admin@localhost','".json_encode($roles)."')");

$coredb->exec("CREATE TABLE `apiusers` (
	`id` INT(10) NOT NULL AUTO_INCREMENT,
	`username` VARCHAR(50) NULL DEFAULT NULL,
	`password` VARCHAR(255) NULL DEFAULT NULL,
	`apikey` VARCHAR(200) NULL DEFAULT NULL,
	`access` TEXT NULL DEFAULT NULL,
	`modify` TEXT NULL DEFAULT NULL,
	`own` TEXT NULL DEFAULT NULL,
	`created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	`status` ENUM('active','inactive') NULL DEFAULT 'active',
	PRIMARY KEY (`id`) USING BTREE
)");
$coredb->exec("INSERT INTO apiusers (username,password,apikey,access,modify,own) VALUES ('admin','63ad82ed479d975b05f5f12067fc2937','WVdSdGFXND09Pk5qTmhaRGd5WldRME56bGtPVGMxWWpBMVpqVm1NVEl3TmpkbVl6STVNemM9','[]','[]','[]')");
