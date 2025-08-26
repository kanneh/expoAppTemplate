<?php 
$error="";
$ass = json_decode($_SESSION['ASS'],true);
$total=0;
if($ass['error']){
    $error = $ass['error']; 
}else{
    foreach ($ass['assesment'] as $aass) {
        $total += $aass['ASS_AMT'];
    }
}
if($_SERVER['REQUEST_METHOD'] == "POST"){
    try {
        if(isset($_POST['settlepayment']) && isset($_POST["tb_accountname"])){
            $db = new PDO($DRIVER,$DBUSER,$DBPASSWORD);
            // $sql="DROP TABLE IF EXISTS testbankpayments";
            // $stm = $db->prepare($sql);
            // if(!$stm){
            //     throw new Exception("Could not complete your payment try again", 1);
            // }
            // $stm->execute();
            // $sql = "CREATE TABLE testbankpayments(id INT PRIMARY KEY AUTO_INCREMENT, acc_number VARCHAR(20), acc_name VARCHAR(20), acc_balance DECIMAL(25,2), assnbr VARCHAR(15), assamount DECIMAL(25,2),requesttime DATETIME)";
            // $stm=$db->prepare($sql);
            // if(!$stm){
            //     throw new Exception("Could not complete your payment try again", 1);
            // }
            // $stm->execute();
            $sql = "INSERT INTO testbankpayments SET acc_number=:accnum, acc_name=:accname, acc_balance=:accbalance, assnbr=:assnbr, assamount=:assamount,requesttime=:reqtime";
            $stm = $db->prepare($sql);
            if(!$stm){
                throw new Exception("Could not complete your payment try again", 1);
            }
            $stm->bindValue(":accnum",$_POST['tb_accountno']);
            $stm->bindValue(":accname",$_POST['tb_accountname']);
            $stm->bindValue(":accbalance",$_POST['tb_accountbalance']);
            $stm->bindValue(":reqtime",date("Y-m-d H:i:s"));
            $stm->bindValue(":assnbr",$ass['assinfo']['SYSAssNBR']);
            $stm->bindValue(":assamount",$total);
            if(!$stm->execute()){
                throw new Exception("Could not complete your payment try again", 1);
            }
            $id = $db->lastInsertId();
            $id = "TB-".str_pad($id,5,"0",STR_PAD_LEFT);
            $_SESSION['mop']=json_encode([
                'name'=>'Test Bank',
                'receipt_number'=>$id,
                'amount'=>$total
            ]);
            header("Location: ".getModuleUrl("receivepay.php",dirname(__FILE__)."/../"));
        }
    } catch (\Throwable $th) {
        $error = $th->getMessage();
    }
}
?>
<div class="offset-md-2 col-md-8 mt-5">
    <div class="h3 border-bottom text-center mb-2">Test Bank</div>
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
    <form method="post" action="">
        <?php crf(); ?>
        <div class="mb-2">
            <div class="h4">Assement Number:<?php echo $ass['assinfo']['SYSAssNBR']; ?></div>
            <div class="h5">You will be paying <?php echo number_format($total,2); ?></div>
        </div>
        <div class="mb-2">
            <label>Account No</label>
            <input type="text" value="" name="tb_accountno" class="form-control"/>
        </div>
        <div class="mb-2">
            <label>Account Name</label>
            <input type="text" value="" name="tb_accountname" class="form-control"/>
        </div>
        <div class="mb-2">
            <label>Account Balance</label>
            <input type="number" value="<?php echo $total; ?>" name="tb_accountbalance" class="form-control"/>
        </div>
        <div class="mb-2">
            <input type="submit" name="settlepayment" value="Verify" class="btn btn-primary"/>
        </div>
    </form>
</div>
