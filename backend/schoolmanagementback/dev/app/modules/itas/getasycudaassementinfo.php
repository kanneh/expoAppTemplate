<?php 
$error=""; 
try {
    $odb = new Ocidb([
        "connectionstring"=>$ASYDB,
        "username"=>$ASYUSER,
        "password"=>$ASYPASS
    ]);
    $sql = "SELECT
    sad_gen.ide_cuo_cod rcp_cuo_cod,
    ref_tax.tax_dsc tax_dsc,
    tax.tax_amt ass_amt,
    sad_gen.ast_ayr,
    sad_gen.ide_ast_ser,
    sad_gen.ide_ast_nbr,
    sad_gen.instanceid
FROM
    sad_general_segment sad_gen
    INNER JOIN sad_global_taxes tax ON sad_gen.instanceid = tax.instanceid
    INNER JOIN untaxtab ref_tax ON tax.tax_cod = ref_tax.tax_cod
       AND ref_tax.valid_from <= sad_gen.ide_reg_dat
       AND (
            ref_tax.valid_to IS NULL
            OR ref_tax.valid_to > sad_gen.ide_reg_dat
        )
WHERE
    sad_gen.ast_ayr = :astyr
    AND   sad_gen.ide_ast_ser=:astser
    AND sad_gen.ide_ast_nbr = :astnbr
    AND sad_gen.ide_cuo_cod = :office
UNION ALL
SELECT
    sad_gen.ide_cuo_cod rcp_cuo_cod,
    ref_tax.tax_dsc tax_dsc,
    tax.tax_amt ass_amt,
    sad_gen.ast_ayr,
    sad_gen.ide_ast_ser,
    sad_gen.ide_ast_nbr,
    sad_gen.instanceid
FROM
    sad_general_segment sad_gen
    INNER JOIN sad_tax_totals tax ON sad_gen.instanceid = tax.instanceid
                                     AND tax.tax_mop = '1'
    INNER JOIN untaxtab ref_tax ON tax.tax_cod = ref_tax.tax_cod
       AND ref_tax.valid_from <= sad_gen.ide_reg_dat
       AND (
        ref_tax.valid_to IS NULL
        OR ref_tax.valid_to > sad_gen.ide_reg_dat
        )
WHERE
    sad_gen.ast_ayr = :astyr
    AND   sad_gen.ide_ast_ser=:astser
    AND sad_gen.ide_ast_nbr = :astnbr
    AND sad_gen.ide_cuo_cod = :office";
    $stmt = $odb->prepare($sql);
    oci_bind_by_name($stmt, ":astser", $_POST['ast_ser']);
    oci_bind_by_name($stmt, ":office", $_POST['ast_office']);
    oci_bind_by_name($stmt, ":astnbr", $_POST['ast_nbr']);
    oci_bind_by_name($stmt, ":astyr", $_POST['ast_ayr']);

    $res = $odb->execute($stmt,$sql);
    $assdt = $res->rows;
    $assstatus = "Paid";
    if($res->row){
        $assstatus = $odb->query("select status from (SELECT
                *
            FROM
                un_asybrk_track a
            WHERE
                a.c_binder_id = 'un.asybrk B_asysad'
                AND   a.ied_id = (SELECT
                        ied_id
                    FROM
                        un_asybrk_ied
                    WHERE
                        instance_id = :instanceId
                        AND   binder_id = 'B_asysad')
            ORDER BY
                a.doc_ver DESC
            fetch first 1 rows only)",['instanceId'=>$res->row['INSTANCEID']])->row;

        if($assstatus){
            $assstatus = $assstatus['STATUS'];
        }
        $sad = $odb->query("SELECT * FROM sad_general_segment where instanceid = :instanceId",['instanceId'=>$res->row['INSTANCEID']])->row;
        if($sad){
            $tbp = $sad["FIN_AMT_TBP"];
            if(!$tbp) $tbp = 0;
            $receiptSerial = $sad['IDE_RCP_SER'];
            if($receiptSerial){
                if($tbp < 0){
                    throw new Exception("Declaration already refunded", 1);
                }else{
                    throw new Exception("Declaration already paid", 1);
                }
            }
            if($tbp < 0){
                throw new Exception("Declaration cannot be paid, it must be refunded",1);
            }
            $dty = $sad['FIN_AMT_DTY'];
            if(!$dty) $dty=0;
            $creditaccount = $sad["FIN_ACC"];
            if($creditaccount != "" && $tbp == $dty){
                throw new Exception("Declaration must be paid by credit",1);
            }
            $params = [
                "officecod"=>$sad['IDE_CUO_COD'],
                "decser"=>$sad['IDE_REG_SER'],
                "decnbr"=>$sad['IDE_REG_NBR'],
                "decyear"=>$sad['DEC_REF_YER']
            ];
            $_SESSION['ASY_REG_PARAMS'] = json_encode($params);
        }else{
            throw new Exception("SAD instance not found",1);
        }
    }
    // $error = $assstatus;
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<div class="offset-md-2 col-md-8 mt-5">
    <div class="h3 border-bottom text-center mb-2">ASYCUDA Assement Details</div>
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
    <?php if($assdt): ?>
        <table class="table table-bordered">
            <tr>
                <th style="border-color: #000000;">Tax</th>
                <th style="border-color: #000000;">Amount</th>
            </tr>
            <?php $tot=0; foreach($assdt as $ast): 
                $tot+=$ast['ASS_AMT'];
                ?>
                <tr>
                    <td style="border-color: #000000;"><?php echo $ast['TAX_DSC']; ?></td>
                    <td class="text-right" style="border-color: #000000;"><?php echo number_format($ast['ASS_AMT']); ?></td>
                </tr>
            <?php endforeach ?>
            <tfoot>
                <tr>
                    <th class="text-right">Total</th>
                    <th class="text-right" style="border-bottom-color: #000000;border-bottom-width:5px;border-bottom-style:double;"><?php $_SESSION['ASS_TOT'] = $tot; echo number_format($tot); ?></th>
                </tr>
            </tfoot>
        </table>
    <?php else: ?>
        <div class="text-center">
            <i>Assement not found</i>
            <a href="<?php echo getModuleUrl('initiateasycuda.php',dirname(__FILE__)."/") ?>">Go Back</a>
        </div>

    <?php endif ?>
    <?php if($assstatus == "Assessed" && !$error): ?>
        <form method="post" action="<?php echo getModuleUrl('initiateasycudapay.php',dirname(__FILE__)."/") ?>" class="text-right">
            <input type="hidden" name="assser" value="<?php echo $_POST['ast_ser'] ?>" />
            <input type="hidden" name="assoffice" value="<?php echo $_POST['ast_office'] ?>" />
            <input type="hidden" name="assnbr" value="<?php echo $_POST['ast_nbr'] ?>" />
            <input type="hidden" name="assyr" value="<?php echo $_POST['ast_ayr'] ?>" />
            <button class="btn btn-primary">Continue</button>
        </form>
    <?php endif ?>
</div>