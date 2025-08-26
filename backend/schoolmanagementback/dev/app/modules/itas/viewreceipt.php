<?php
try {
    // print_r($_GET);
    if(!isset($_GET['data'])){
        echo "invalid Receipt";
        exit();
    }
    $data = base64_decode($_GET['data']);
    // echo $data;
    $stm = $coredb->prepare("SELECT * FROM recpay WHERE id = :id");
    if(!$stm){
        echo "Error in processing receipt";
        exit();
    }
    $stm->bindValue(":id",$data);
    if(!$stm->execute()){
        echo "Error in processing receipt";
        exit();
    }
    $receipt = $stm->fetch(PDO::FETCH_ASSOC);
    // print_r($receipt);

    $assdt = [];
    $total = 0;
    $nrarecnbr = "";
    $tin = "";
    $taxpayer = "";
    if(str_starts_with($receipt['assnbr'],"ASY")){
        $stm = $coredb->prepare("SELECT response,recyear,recser,recnbr,cmptin,cmpname,assoffice FROM asycudaevents where id = :id");
        $stm->bindValue(":id",intval(explode("-",$receipt['assnbr'])[1]));
        $stm->execute();
        $resu = $stm->fetch(PDO::FETCH_ASSOC);
        $nrarecnbr = $resu['assoffice']." ".$resu['recyear']." ".$resu['recser'].$resu['recnbr'];
        $tin = $resu['cmptin'];
        $taxpayer = $resu['cmpname'];
        $resu = json_decode($resu['response'],true);
        if($resu != null){
            foreach ($resu as $row) {
                $assdt[] = [
                    $row['TAX_DSC'],
                    number_format($row['ASS_AMT'])
                ];
                $total += $row['ASS_AMT'];
            }
        }
    }
    $rec = [
        'recordno' => $receipt['id'],
        'nrarecnbr' => $nrarecnbr,
        'mopref' => $receipt['recnbr'],
        'assno' => $receipt['assnbr'],
        'items'=>[
            'headers'=>[
                'Tax',
                'Amount'
            ],
            'body'=>$assdt,
            'footer'=>[
                'Total',
                number_format($total)
            ],
        ],
        'tin'=>$tin,
        'taxpayer'=>explode("\n",$taxpayer)[0],
        'sysfrom'=>$receipt['sysfrom']
    ];

    require __DIR__."/../../../api/functions.php";
    header("Content-Type: application/pdf");
    echo generateReceipt($rec);
} catch (\Throwable $th) {
    print_r($th);
}
