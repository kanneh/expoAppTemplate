<?php
$error = "";
try {
    // echo "requiring";
    require __DIR__."/../../../api/functions.php";
    // echo "functions added";
    require __DIR__."/config.php";
    // echo "parameters";
    $ass = json_decode($_SESSION['ASS'],true);
    $mop = json_decode($_SESSION['mop'],true);
    $assinfo = $ass['assinfo'];
    // throw new Exception(json_encode($assinfo), 1);
    
    $receipt = receivePayment(new PDO($DRIVER,$DBUSER,$DBPASSWORD),$mop['receipt_number'],$assinfo['SYSAssNBR'],$mop['amount'],$mop["name"],$assinfo,getid:true);
    // $error = $receipt;
    $url = getModuleUrl('viewreceipt.php',__DIR__."/")."?page_direct=&data=".urlencode(base64_encode($receipt));
    // $error = $url;
} catch (\Throwable $th) {
    $error = $th->getMessage();
}
?>
<?php if($error): ?>
    <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
<?php else: ?>
    <div class="mt-5 offset-md-2 col-md-8">
        <div class="text-italic h4 pt-3 mb-2">
        Thank you for paying NRA.
        </div>
        <div class="text-italic">
        Receipt.
        </div>
        <iframe src="<?php echo $url ?>" style="width:100%;height:90vh"></iframe>
    </div>
<?php endif ?>
