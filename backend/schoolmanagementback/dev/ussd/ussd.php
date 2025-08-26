<?php
class NRAUSSD{
    
    private $pages=array();
    public $sessionId;
    public $msisdn;
    private $api;
    
    
    function __construct()
    {
        $this->api=new NRAApi();
    }
/*Average Prices*/
    //display the average price
    // public function getAveragePrice($louma,$product)
    // {
    //     $averageprices=$this->api->getAveragePriceProductAndLouma($product,$louma);
    //     //print_r($product);
    //     $link=array();
    //     for ($i=0; $i < count($averageprices); $i++) { 
    //         $ld=date("d-M-Y",strtotime($averageprices[$i]['dateupdated']))." is NLe ";
    //         if($averageprices[$i]['averageprice'] !== ""){
    //             $ld.=number_format(str_replace(",","",$averageprices[$i]['averageprice']));
    //         }
    //         $ld.=" per ".$averageprices[$i]['unit'];
    //         $links[$ld]='';
    //     }
    //     if (count($links) == 0) {
    //         $this->inComplete('Sorry but there are no data currently available.');
    //     }else{
    //       $this->pages[]=array(
    //           'ismenu'=>'true',
    //           'nav'=>'end',
    //       'title'=>'The average price for '.$this->api->getProductName($product).' from '.$this->api->getLoumaName($louma)." as at:",
    //       'links'=>$links
    //         );  
    //     }
        
    //     $this->getRequest('https://akisaid.com/sms/send.php?phone='.$this->msisdn.'&message=Thank%20you%20for%20using%20AKIS%20Aid');
        
    // }
    // //display the choose product menu
    // public function chooseProduct($louma,$next)
    // {
    //     $products=$this->api->getAllProducts($louma);
    //     //print_r($product);
    //     $link=array();
    //     for ($i=0; $i < count($products); $i++) { 
    //         $links[$products[$i]['name']]='text=1*1*1*1*1&next='.$next."&id=".$products[$i]['id']."&louma=".$louma;
    //     }
    //     if (count($links) == 0) {
    //         $this->inComplete('Sorry but there are no data currently available.');
    //     }else{
    //       $this->pages[]=array(
    //           'ismenu'=>'true',
    //           'nav'=>'default',
    //       'title'=>'Please Choose a Product',
    //       'links'=>$links
    //         );  
    //     }
    // }
    // //display the choose louma menu
    // public function chooseLouma($chiefdom,$next)
    // {
        
    //     $loumas=$this->api->getChiefdomLoumas($chiefdom);
    //     //print_r($loumas);
    //     $link=array();
    //     for ($i=0; $i < count($loumas); $i++) { 
    //         $links[$loumas[$i]['name']]='text=1*1*1*1&next='.$next."&id=".$loumas[$i]['id'];
    //     }
    //     if (count($links) == 0) {
    //         $this->inComplete('Sorry but there are no data currently available.');
    //     }else{
    //       $this->pages[]=array(
    //           'ismenu'=>'true',
    //           'nav'=>'default',
    //       'title'=>'Please Choose a Louma',
    //       'links'=>$links
    //         );  
    //     }
    // }
/*end of Average Prices*/
/*PAY NRA*/
    public function payNra(){
        // $this->api->addUsage($this->msisdn);
        $this->pages[]=array(
            'ismenu'=>'true',
            'nav'=>'default',
        'title'=>'Welcome to Pay NRA. Choose the NRA System',
        'links'=>array(
            'ASYCUDA'=>'text=1*1&next=asycuda',
            'ITAS'=>'text=1*1&next=itas',
            'NTR'=>'text=1*1&next=ntr'
        ));
    }
    public function payNraASYCUDA(){
        // $this->api->addUsage($this->msisdn);
        $this->pages[]=array(
            'ismenu'=>'true',
            'nav'=>'default',
        'title'=>'ASYCUDA',
        'forms'=>array(
            'action'=>APPURL.'?text=1*1*1&next=asycuda',
            'kind'=>'',
            'name'=>'ASSER',
            'prompt'=>"Enter Assessment Serial"
        ));
    }
    public function payNraASYCUDASER($ser){
        // $this->api->addUsage($this->msisdn);
        $this->pages[]=array(
            'ismenu'=>'true',
            'nav'=>'default',
        'title'=>'ASYCUDA',
        'forms'=>array(
            'action'=>APPURL."?text=1*1*1*1&next=asycuda&ASSER=$ser",
            'kind'=>'',
            'name'=>'ASNBR',
            'prompt'=>"Enter Assessment Number"
        ));
    }
    public function payNraASYCUDANBR($ser,$nbr){
        // $this->api->addUsage($this->msisdn);
        $this->pages[]=array(
            'ismenu'=>'true',
            'nav'=>'default',
        'title'=>'ASYCUDA',
        'forms'=>array(
            'action'=>APPURL."?text=1*1*1*1*1&next=asycuda&ASSER=$ser&ASNBR=$nbr",
            'kind'=>'',
            'name'=>'ASOFFICE',
            'prompt'=>"Enter Assessment Office"
        ));
    }
    public function payNraASYCUDAOffice($ser,$nbr,$office){
        // $this->api->addUsage($this->msisdn);
        $this->pages[]=array(
            'ismenu'=>'true',
            'nav'=>'default',
        'title'=>'ASYCUDA',
        'forms'=>array(
            'action'=>APPURL."?text=1*1*1*1*1*1&next=asycuda&ASSER=$ser&ASNBR=$nbr&ASOFFICE=$office",
            'kind'=>'',
            'name'=>'ASYEAR',
            'prompt'=>"Enter Assessment Year"
        ));
    }
    public function payNraASYCUDAYear($ser,$nbr,$office,$year){
        // $this->api->addUsage($this->msisdn);
        $office = strtoupper($office);
        $ser = strtoupper($ser);
        $ass = $this->api->getAsycudaAssessment($ser,$nbr,$office,$year);
        // print_r($ass);
        if($ass['error']){
            $this->pages[]=array(
                'ismenu'=>'false',
                'nav'=>'end',
                'title'=>$ass['error']
            );
        }else{
            $total = 0;
            foreach ($ass['assesment'] as $tax) {
                $total+=$tax['ASS_AMT'];
            }
            $this->pages[]=array(
                'ismenu'=>'true',
                'nav'=>'default',
            'title'=>'ASYCUDA',
            'forms'=>array(
                'action'=>APPURL."?text=1*1*1*1*1*1*1&next=asycuda&ASSER=$ser&ASNBR=$nbr&ASOFFICE=$office&ASYEAR=$year",
                'kind'=>'',
                'name'=>'UPASS',
                'prompt'=>'You are about to pay NRA the sum of NLe '.number_format($total,2). " for ASYCUDA assement $year $office $ser$nbr. Please confirm by entering your secret number or 2 to cancel"
            ));
        }
    }
    public function payNraASYCUDAPIN($ser,$nbr,$office,$year,$pin){
        // $this->api->addUsage($this->msisdn);
        $office = strtoupper($office);
        $ser = strtoupper($ser);
        $ass = $this->api->getAsycudaAssessment($ser,$nbr,$office,$year);
        // print_r($ass);
        if($ass['error']){
            $this->pages[]=array(
                'ismenu'=>'false',
                'nav'=>'end',
                'title'=>$ass['error']
            );
        }else{
            $total = 0;
            foreach ($ass['assesment'] as $tax) {
                $total+=$tax['ASS_AMT'];
            }
            //TODO: Actual Payment must be made here and get mop
            $mop = [
                'name'=>'Orange USSD',
                'amount'=>$total,
                'receipt_number'=>uniqid()
            ];
            $assinfo = $ass['assinfo'];
            $result = $this->api->payAsycuda($mop['receipt_number'],$assinfo['SYSAssNBR'],$mop['amount'],$mop["name"],$assinfo);
            $this->pages[]=array(
                'ismenu'=>'true',
                'nav'=>'default',
            'title'=>'ASYCUDA',
            'forms'=>array(
                'action'=>APPURL."?text=1*1*1*1*1*1*1&next=asycuda&ASSER=$ser&ASNBR=$nbr&ASOFFICE=$office&ASYEAR=$year",
                'kind'=>'',
                'name'=>'UPASS',
                'prompt'=>'You are about to pay NRA the sum of NLe '.number_format($total,2). " for ASYCUDA assement $year $office $ser$nbr. Please confirm by entering your secret number or 2 to cancel"
            ));
        }
    }
/*End PAY NRA*/

/*General*/
    //display the choose chiefdom menu
    // public function chooseChiefdom($district,$next,$apifunction='getDistrictChiefdoms')
    // {
    //     $chiefdoms=$this->api->$apifunction($district);
    //     $link=array();
    //     for ($i=0; $i < count($chiefdoms); $i++) { 
    //         $link[$chiefdoms[$i]['name']]='text=1*1*1&next='.$next."&id=".$chiefdoms[$i]['id'];
    //     }
    //     if (count($link) == 0) {
    //         $this->inComplete('Sorry but there are no data currently available.');
    //     }else{
    //       $this->pages[]=array(
    //           'ismenu'=>'true',
    //           'nav'=>'default',
    //       'title'=>'Please Choose a Chiefdom',
    //       'links'=>$link
    //         );  
    //     }
    // }
    // //display the choose district menu
    // public function chooseDistrict($next,$apifunction='getAllDistricts')
    // {
    //     $districts=$this->api->$apifunction();
    //     $link=array();
    //     for ($i=0; $i < count($districts); $i++) { 
    //         $link[$districts[$i]['name']]='text=1*1&next='.$next."&id=".$districts[$i]['id'];
    //     }
    //     if (count($link) == 0) {
    //         $this->inComplete('Sorry but there are no data currently available.');
    //     }else{
    //       $this->pages[]=array(
    //           'ismenu'=>'true',
    //           'nav'=>'default',
    //       'title'=>'Please Choose a District',
    //       'links'=>$link
    //         );  
    //     }
    // }
    /*Main Menu */
    public function mainMenu(){
        // $this->api->addUsage($this->msisdn);
        $this->pages[]=array(
            'ismenu'=>'true',
            'nav'=>'default',
        'title'=>'Welcome to NRA. Choose',
        'links'=>array(
            'Pay NRA Taxes'=>'text=1&next=pay',
            'Send Complain'=>'text=1&next=complain',
            'Find NRA Office'=>'text=1&next=offices',
            'Subscribe to NRA System Update Info'=>'text=1&next=subsysupdates',
            'Subscribe to NRA Tax Tips'=>'text=1&next=subtaxtips'
        ));
    }
    /*Unknown Choice */
    public function invalidRequest(){
        $this->pages[]=array(
            'ismenu'=>'false',
            'nav'=>'end',
            'title'=>'The service you are requesting for is not available.'
        );
    }
    /*Incomplete Menu*/
    public function inComplete($msg='Thank you for now the rest will follow soon.'){
        $this->pages[]=array(
            'ismenu'=>'false',
            'nav'=>'end',
            'title'=>$msg
        );
    }
/*end*/
/*core*/

    function getRequest($url, $refer = "", $timeout = 10)
    {
        $ssl = stripos($url,'https://') === 0 ? true : false;
        $curlObj = curl_init();
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_FOLLOWLOCATION => 1,
            CURLOPT_AUTOREFERER => 1,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; MSIE 5.01; Windows NT 5.0)',
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_0,
            CURLOPT_HTTPHEADER => ['Expect:'],
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        ];
        if ($refer) {
            $options[CURLOPT_REFERER] = $refer;
        }
        if ($ssl) {
            //support https
            $options[CURLOPT_SSL_VERIFYHOST] = false;
            $options[CURLOPT_SSL_VERIFYPEER] = false;
        }
        curl_setopt_array($curlObj, $options);
        $returnData = curl_exec($curlObj);
        if (curl_errno($curlObj)) {
            //error message
            $returnData = curl_error($curlObj);
        }
        curl_close($curlObj);
        return $returnData;
    }


    public function outPut($sessionId=1){
        $dom=new DOMDocument("1.0","ISO-8859-1");
        $pages=$dom->createElement("pages");
        $pdescr=new DOMAttr('descr','');
        $pages->setAttributeNode($pdescr);

        $implementation = new DOMImplementation();
        $dom->appendChild($implementation->createDocumentType('pages SYSTEM "cellflash.dtd"'));


        for ($i=0;$i<count($this->pages);$i++) {
            $page=$dom->createElement("page",$this->pages[$i]['title']);
            $pdescr=new DOMAttr('descr','');
            $page->setAttributeNode($pdescr);
            $phist=new DOMAttr('hist','dohist');
            $page->setAttributeNode($phist);
            $pnav=new DOMAttr('nav',$this->pages[$i]['nav']);
            $page->setAttributeNode($pnav);
            $pismenu=new DOMAttr('ismenu',$this->pages[$i]['ismenu']);
            $page->setAttributeNode($pismenu);
            $pvolatile=new DOMAttr('volatile','false');
            $page->setAttributeNode($pvolatile);
            
            $br=$dom->createElement("br");
            $page->appendChild($br);
                    
            if(isset($this->pages[$i]['links'])){
                foreach($this->pages[$i]['links'] as $mkey => $mvalue){
                    $link=$dom->createElement("a",$mkey);
                    $href=new DOMAttr("href",APPURL."?sessionId=".$this->sessionId."&".$mvalue);
                    $link->setAttributeNode($href);
                    $page->appendChild($link);
                    $br=$dom->createElement("br");
                    $page->appendChild($br);
                }
            }
            if(isset($this->pages[$i]['list'])){
                foreach($this->pages[$i]['list'] as $mkey => $mvalue){
                    $link=$dom->createElement("p",$mkey);
                    $page->appendChild($link);
                    $br=$dom->createElement("br");
                    $page->appendChild($br);
                }
            }
            if(isset($this->pages[$i]['forms'])){
                $mkey=$this->pages[$i]['forms'];
                $form=$dom->createElement("form");
                $act=new DOMAttr("action",$mkey['action']);
                $meth=new DOMAttr("method","GET");
                $form->setAttributeNode($act);
                $form->setAttributeNode($meth);
                $entry=$dom->createElement("entry");
                $entrykind=new DOMAttr("kind",$mkey['kind']);
                $entryname=new DOMAttr('var',$mkey['name']);
                $entryprompt=$dom->createElement("prompt",$mkey['prompt']);
                $entry->appendChild($entryprompt);
                $entry->setAttributeNode($entryname);
                $entry->setAttributeNode($entrykind);
                $form->appendChild($entry);
                $page->appendChild($form);
            }
            $pages->appendChild($page);
        }
        $dom->appendChild($pages);
        print $dom->saveXML();
    }
    /*end*/
}