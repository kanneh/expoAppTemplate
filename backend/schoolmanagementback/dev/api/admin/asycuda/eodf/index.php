<?php
$error = "";
try {
    if($_SERVER['REQUEST_METHOD'] != "POST"){
        http_response_code(405);
        throw new Exception("Method not supported", 1);
    }
    if(empty($_POST)){
        // parse_str(file_get_contents("php://input"),$_POST);
        $_POST = json_decode(file_get_contents("php://input"),true);
    }
    require __DIR__."/../../../functions.php";
    require __DIR__."/../config.php";
    // throw new Exception(json_encode($_POST), 1);
    $response = [
        "matched"=>[],
        "present"=>[],
        "missing"=>[],
    ];
    $transactions = $_POST['transactions'];
    $mop = $_POST['mop'];
    $response['debugin'] = $transactions;

    $db = new PDO($DRIVER,$DBUSER,$DBPASSWORD);
    $stm = $db->prepare("SELECT recnbr,assamount,requesttime FROM recpay WHERE sysfrom = :sysfrom AND date(requesttime) = :reqtime");
    $stm->bindValue(":sysfrom",$mop['name']);
    $stm->bindValue(":reqtime",$mop['date']);
    $stm->execute();
    $rows = $stm->fetchAll(PDO::FETCH_ASSOC);
    $response['debugout'] = $rows;
    foreach($rows as $row){
        $ntrs = [];
        $found = 0;
        for ($i=0; $i < count($transactions); $i++) { 
            $trans = $transactions[$i];
            if($row['recnbr'] == $trans['receipt_number'] && $row['assamount'] == $trans['amount']){
                $response['matched'][] = $trans;
                $found=1;
                if(count($transactions)>$i+1){
                    $ntrs = array_merge($ntrs,array_slice($transactions,$i+1));
                }
                break;
            }else{
                $ntrs[] = $trans;
            }
        }
        $transactions = $ntrs;
        if(!$found){
            $response['present'][] = $row;
        }
    }
    $response['missing'] = $transactions;
    header("Content-Type: application/json");
    echo json_encode($response,JSON_PRETTY_PRINT);
    // throw new Exception("Invalid receipt generated", 1);
} catch (\Throwable $th) {
    header("Content-Type: application/json");
    echo json_encode([
        "error"=>$th->getMessage()
    ],JSON_PRETTY_PRINT);
}
