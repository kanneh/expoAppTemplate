<?php
class NRAApi{
    public function payAsycuda($recnbr,$assnbr,$assamount,$actor,$assparams){
        require __DIR__."/../api/functions.php";
        require __DIR__."/../app/core/ocidb.php";
        $payid =  receivePayment(new PDO($DRIVER,$DBUSER,$DBPASSWORD), $recnbr, $assnbr, $assamount,$actor,$assparams,true);
    }
    public function getAsycudaAssessment($ser,$nbr,$office,$year){
        require __DIR__."/../api/functions.php";
        require __DIR__."/../app/core/ocidb.php";
        //TODO: find user for each MC
        $user='test';
        return getASYCUDAAssesmentInfo($ser,$office,$nbr,$year,$user);
    }
    // //Add Usage
    // public function addUsage($msisdn){
    //     return dbquery("INSERT INTO `".TB_PRE."ussd_usage` (accdate,msisdn) VALUES('".date("Y-m-d")."','".dbescape($msisdn)."')");
    // }
    // //get loumas in a chiefdom
    
    // public function getCheifdomNLoumas($chiefdom)
    // {
    //     return dbquery("SELECT `name` FROM `".TB_PRE."louma` WHERE `chiefdom`='".dbescape($chiefdom)."'")->rows;
    // }
    
    // //get all seed input vendor Chiefdom
	// public function getSeedVendorchiefdoms($district)
	// {
	// 	return dbquery("SELECT DISTINCT chf.name AS name, chf.id as id FROM ".TB_PRE."seeds_vendors AS svds INNER JOIN ".TB_PRE."chiefdom AS chf ON svds.chiefdom=chf.id WHERE chf.district='".dbescape($district)."'")->rows;
	// }
	// //get all seed input vendor districts
	// public function getSeedVendorDistricts()
	// {
	// 	return dbquery("SELECT DISTINCT ds.name AS name, ds.id as id FROM ".TB_PRE."seeds_vendors AS svds INNER JOIN ".TB_PRE."district AS ds ON svds.district=ds.id")->rows;
	// }
	// //get all fsas in a district
	// public function getFSASDistrictFSAS($district)
	// {
	// 	return dbquery("SELECT `fsa`,`location`,`contact` FROM `".TB_PRE."fsa` WHERE `district`='".dbescape($district)."'")->rows;
	// }
	// //get FSAS Districts
	// public function getFSASDistricts()
	// {
	// 	return dbquery("SELECT DISTINCT ds.name,ds.id FROM ".TB_PRE."fsa as fsas INNER JOIN ".TB_PRE."district as ds ON ds.id=fsas.district")->rows;
	// }
	// //get District Name
	// public function getDistrictName($district)
	// {
	// 	return dbquery("SELECT `name` FROM `".TB_PRE."district` WHERE `id`='".dbescape($district)."'")->row['name'];
	// }
	// //get abcs in a district
	// public function getABCDistrictABCS($district)
	// {
	// 	return dbquery("SELECT `abc`,`location`,`contact` FROM `".TB_PRE."abc` WHERE `district`='".dbescape($district)."'")->rows;
	// }
	// //get abc districts
	// public function getABCDistricts()
	// {
	// 	return dbquery("SELECT DISTINCT ds.name,ds.id FROM `".TB_PRE."abc` as abcs INNER JOIN ".TB_PRE."district as ds ON ds.id=abcs.district")->rows;
	// }
	// //get radio stations in a chiefdom
	// public function getRadioChiefdomRadios($chiefdom)
	// {
	// 	return dbquery("SELECT `radio`,`address`,`contact` FROM `".TB_PRE."chiefdom_radio` WHERE `district`='".dbescape($chiefdom)."'")->rows;
	// }
	// //get radio districts
	// public function getRadioDistricts()
	// {
	// 	return dbquery("SELECT  DISTINCT ds.name, ds.id FROM ".TB_PRE."chiefdom_radio as rc INNER JOIN ".TB_PRE."district as ds ON ds.id=rc.district")->rows;
	// }
	// //get radio chiefdoms in a district
	// public function getRadioDistrictChiefdoms($district)
	// {
	// 	return dbquery("SELECT  DISTINCT cf.name, cf.id FROM ".TB_PRE."chiefdom_radio as rc INNER JOIN ".TB_PRE."chiefdom as cf ON cf.id=rc.chiefdom INNER JOIN ".TB_PRE."district as ds ON ds.id=cf.district WHERE ds.id='".dbescape($district)."'")->rows;
	// }
	// //get weather forecast chiefdom
	// public function getForecastchiefdom($district)
	// {
	// 	return dbquery("SELECT  DISTINCT cf.name as name,cf.id as id FROM ".TB_PRE."weather_forecast as wf INNER JOIN ".TB_PRE."chiefdom as cf ON wf.chiefdom = cf.id WHERE cf.district='".dbescape($district)."'")->rows;
	// }
	// //get weather forecast districts
	// public function getForecastDistricts()
	// {
	// 	return dbquery("SELECT  DISTINCT ds.name as name,ds.id as id FROM ".TB_PRE."weather_forecast as wf INNER JOIN ".TB_PRE."district as ds ON wf.district = ds.id")->rows;
	// }
	// //get forecast for a chiefdom
	// public function getChiefdomForecast($chiefdom)
	// {
	// 	return dbquery("SELECT `forecast` FROM `".TB_PRE."weather_forecast` WHERE `district`='".dbescape($chiefdom)."' ORDER BY `forecastdate` DESC LIMIT 0,1")->rows;
	// }
	// //get chiefdom name
	// public function getChiefdomName($chiefdom)
	// {
	// 	return dbquery("SELECT `name` FROM `".TB_PRE."chiefdom` WHERE `id`='".dbescape($chiefdom)."'")->row['name'];
	// }
	// //get all seed,seedling and input vendors for a chiefdom
	// public function getChiefdomSeedVendors($chiefdom)
	// {
	// 	return dbquery("SELECT `vendorname` as name, `vendorcontact` as contact, `item` FROM `".TB_PRE."seeds_vendors` WHERE `district`='".dbescape($chiefdom)."'")->rows;
	// }
	// //get a village name
	// public function getVillageName($village)
	// {
	// 	return dbquery("SELECT `name` FROM `".TB_PRE."village` WHERE `id`='".dbescape($village)."'")->row['name'];
	// }
	// //get nearest loumas for a village
	// public function getVillageNearestLoumas($village)
	// {
	// 	return dbquery("SELECT lm.name as nearestlouma FROM ".TB_PRE."village_louma as vll INNER JOIN ".TB_PRE."village as vl ON vl.id=vll.village INNER JOIN ".TB_PRE."louma as lm ON lm.id=vll.louma WHERE vll.village='".dbescape($village)."'")->rows;
	// }
	// //get all villages in a chiefdom
	// public function getChiefdomVillages($chiefdom)
	// {
	// 	return dbquery("SELECT v.id AS id, v.name AS name FROM aga_village_louma AS vl INNER JOIN aga_village AS v ON vl.village = v.id WHERE `chiefdom`='".dbescape($chiefdom)."'")->rows;
	// }

	// //get chiefdoms in a district for villages with nearest loumas
	// public function getVillageNearestLoumaDistrictChiefdoms($district)
	// {
	// 	return dbquery("SELECT DISTINCT chf.id AS id,chf.name AS name FROM ".TB_PRE."village_louma AS vl INNER JOIN ".TB_PRE."louma AS lom ON vl.louma=lom.id INNER JOIN ".TB_PRE."chiefdom AS chf ON lom.chiefdom=chf.id WHERE chf.district='".dbescape($district)."';")->rows;
	// }

	// //get district for villages with nearest loumas
	// public function getVillageNearestLoumaDistricts()
	// {
	// 	return dbquery("SELECT DISTINCT d.id AS id,d.name AS name FROM ".TB_PRE."village_louma AS vl INNER JOIN ".TB_PRE."louma AS lom ON vl.louma=lom.id INNER JOIN ".TB_PRE."chiefdom AS chf ON lom.chiefdom=chf.id INNER JOIN ".TB_PRE."district AS d ON chf.district=d.id;")->rows;
	// }

	// //get the louma name given id
	// public function getLoumaName($louma)
	// {
	// 	return dbquery("SELECT `name` FROM `".TB_PRE."louma` WHERE `id`='".dbescape($louma)."'")->row['name'];
	// }

	// //get the product name given it id
	// public function getProductName($product)
	// {
	// 	return dbquery("SELECT `name` FROM `".TB_PRE."product` WHERE id = '".dbescape($product)."'")->row['name'];
	// }

	// //gets the average price for a product given by $product and a louma given by $louma
	// public function getAveragePriceProductAndLouma($product,$louma)
	// {
	// 	return dbquery("SELECT `averageprice`,`unit`,`dateupdated` FROM `".TB_PRE."averages_prices` WHERE `louma`='".dbescape($louma)."' AND `product` = '".dbescape($product)."' ORDER By `dateupdated` desc LIMIT 0,3 ")->rows;
	// }
	

	// //get chiefdoms in a district with average prices
	// public function getAveragePriceDistrictChiefdoms($district)
	// {
	// 	return dbquery("SELECT DISTINCT chf.id AS id,chf.name AS name FROM ".TB_PRE."averages_prices as avgs INNER JOIN ".TB_PRE."louma AS lom ON avgs.louma = lom.id INNER JOIN ".TB_PRE."chiefdom as chf ON lom.chiefdom = chf.id WHERE chf.district='".dbescape($district)."';")->rows;
	// }

	// //get districts with average price info
	// public function getAveragePriceDistrict()
	// {
	// 	return dbquery("SELECT DISTINCT d.id AS id,d.name AS name FROM ".TB_PRE."averages_prices as avgs INNER JOIN ".TB_PRE."louma AS lom ON avgs.louma = lom.id INNER JOIN ".TB_PRE."chiefdom as chf ON lom.chiefdom = chf.id INNER JOIN ".TB_PRE."district AS d ON chf.district = d.id;")->rows;
	// }

	// //get all the products
	// public function getAllProducts($louma)
	// {
	// 	return dbquery("SELECT DISTINCT pd.id AS id,pd.name AS name FROM ".TB_PRE."averages_prices as avgs INNER JOIN ".TB_PRE."product AS pd ON avgs.product=pd.id WHERE avgs.louma='".dbescape($louma)."';")->rows;
	// }

	// //get all loumas in a chiefdom given by $chiefdom
	// public function getChiefdomLoumas($chiefdom)
	// {
	// 	return dbquery("SELECT DISTINCT lom.id AS id,lom.name AS name FROM ".TB_PRE."averages_prices as avgs INNER JOIN ".TB_PRE."louma AS lom ON avgs.louma = lom.id WHERE lom.chiefdom='".dbescape($chiefdom)."';")->rows;
	// }

	// //gets all the chiefdoms for a district given by $district
    // public function getDistrictChiefdoms($district)
    // {
    // 	return dbquery("SELECT `id`,`name` FROM `".TB_PRE."chiefdom` WHERE `district`='".dbescape($district)."'")->rows;
    // }
    
    // //Gets All The Districts from the table
    // public function getAllDistricts()
    // {
    // 	return dbquery("SELECT `id`,`name` FROM `".TB_PRE."district`")->rows;
    // }
}