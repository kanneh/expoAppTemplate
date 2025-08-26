<?php
error_reporting(E_ERROR);
header("content-type: application/xml; charset=ISO-8859-1");
ini_set("display_errors", 1);
ini_set("log_errors", 1);
require_once 'config.php';
require_once "ussd.php";
require_once "api.php";
$ussd =new NRAUSSD();
//$ussd->log("GET".json_encode($_GET));
//$ussd->log("POST".json_encode($_POST));
//$ussd->log("headers".json_encode(get_headers()));
//$ussd->log("server".json_encode($_SERVER));
//$ussd->log("cookies".json_encode($_COOKIE));
//$ussd->log("put".json_encode($_PUT));
//$ussd->log("session".json_encode($_SESSION));
$sessionId=isset($_SERVER["HTTP_USER_SESSION"])?$_SERVER["HTTP_USER_SESSION"]:'';
$msisdn=isset($_SERVER["HTTP_USER_MSISDN"])?$_SERVER["HTTP_USER_MSISDN"]:'';
if (defined('DEBUG')) {
	$msisdn="23279385786";
	if (!$sessionId) {
		if (isset($_SESSION['sessionId'])) {
			$sessionId=$_SESSION['sessionId'];
		}else{
			session_start();
			$_SESSION['sessionId']=uniqid();
		}
	}
}
//header("Content-Type:text/xml");
//header("content-type: application/xml; charset=ISO-8859-1");
if($msisdn==""){
    $msisdn=$_GET['msisdn'];
}
//$ussd->log("Phone Number Requesting:".$msisdn);
$ussd->sessionId=$sessionId;
$ussd->msisdn=$msisdn;
if (!isset($_GET['text'])) {
	$ussd->mainMenu();
}else{
	$level=count(explode("*", $_GET['text']));
	//print_r($_GET);
	//print_r($level);
	switch($level){
		case 1:
			//print_r("expression");
			switch ($_GET['next']) {
				case 'pay':
					$ussd->payNra();
					break;

				// case 'nearestlouma':
				// 	//print_r("expression");
				// 	$ussd->chooseDistrict("nearestloumadistricts","getVillageNearestLoumaDistricts");
				// 	//print_r("expression");
				// 	break;
				// case 'seedsinput':
				// 	//print_r("expression");
				// 	$ussd->chooseDistrict("seedsinputdistricts");
				// 	//print_r("expression");
				// 	break;
				// case 'weatherclimate':
				// 	//print_r("expression");
				// 	$ussd->chooseDistrict("weatherclimatedistricts","getForecastDistricts");
				// 	//print_r("expression");
				// 	break;
				// case 'radiostations':
				// 	//print_r("expression");
				// 	$ussd->chooseDistrict("radiostationsdistricts","getRadioDistricts");
				// 	//print_r("expression");
				// 	break;
				// case 'ABCS':
				// 	//print_r("expression");
				// 	$ussd->chooseDistrict("ABCSdistricts","getABCDistricts");
				// 	//print_r("expression");
				// 	break;
				// case 'FSAS':
				// 	//print_r("expression");
				// 	$ussd->chooseDistrict("FSASdistricts","getFSASDistricts");
				// 	//print_r("expression");
				// 	break;
				// case 'REG':
				// 	//print_r("expression");
				// 	$ussd->chooseDistrict("REGDistrict","getAveragePriceDistrict");
				// 	//print_r("expression");
				// 	break;
				
				default:
					$ussd->inComplete();
					break;
			}
			break;
		case 2:
			switch ($_GET['next']) {
				case 'asycuda':
					$ussd->payNraASYCUDA();
					break;
				// case 'nearestloumadistricts':
				// 	$ussd->chooseChiefdom($_GET['id'],"nearestloumachiefdoms","getVillageNearestLoumaDistrictChiefdoms");
				// 	break;
				// case 'seedsinputdistricts':
				// 	$ussd->chooseChiefdom($_GET['id'],"seedsinputchiefdoms");
				// 	break;
				// case 'weatherclimatedistricts':
				// 	$ussd->chooseChiefdom($_GET['id'],"weatherclimatechiefdoms","getForecastchiefdom");
				// 	break;
				// case 'radiostationsdistricts':
				// 	$ussd->chooseChiefdom($_GET['id'],"radiostationschiefdoms","getRadioDistrictChiefdoms");
				// 	break;
				
				default:
					$ussd->inComplete();
					break;
			}
			break;
		case 3:
			switch ($_GET['next']) {
				case 'asycuda':
					$ussd->payNraASYCUDASER($_GET['ASSER']);
					break;
				
				default:
					$ussd->inComplete();
					break;
			}
			break;
		case 4:
			switch ($_GET['next']) {
				case 'asycuda':
					$ussd->payNraASYCUDANBR($_GET['ASSER'],$_GET['ASNBR']);
					break;
				
				default:
					$ussd->inComplete();
					break;
			}
			break;
		case 5:
			//print_r("expression");
			switch ($_GET['next']) {
				case 'asycuda':
					$ussd->payNraASYCUDAOffice($_GET['ASSER'],$_GET['ASNBR'],$_GET['ASOFFICE']);
					break;
				
				default:
					$ussd->inComplete();
					break;
			}
			break;
		case 6:
			//print_r("expression");
			switch ($_GET['next']) {
				case 'asycuda':
					$ussd->payNraASYCUDAYear($_GET['ASSER'],$_GET['ASNBR'],$_GET['ASOFFICE'],$_GET['ASYEAR']);
					break;
				
				default:
					$ussd->inComplete();
					break;
			}
			break;
	}
}
$ussd->outPut($sessionId);

