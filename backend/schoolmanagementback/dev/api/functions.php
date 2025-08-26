<?php
require_once(__DIR__.'/../../vendor/autoload.php');
require_once __DIR__.'/../../nrafpdf.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\Label\Label;

use function PHPUnit\Framework\throwException;

/**
 * Generates Receipt QRCode with the provided data
 * @param string $data Data to be added to the QRCode
 * @return string QRCode image data format png
 */
function generateReceiptQrCode(string $data):string{
    try {
        // Create a basic QR code
        $qrCode = QrCode::create($data)
        ->setEncoding(new Encoding('UTF-8'))
        ->setErrorCorrectionLevel(ErrorCorrectionLevel::High)
        ->setSize(300)
        ->setMargin(10);
        
        // Optional: Add a logo
        $logo = Logo::create(__DIR__ . "/../../assets/img/apple-touch-icon.png")
        ->setResizeToWidth(50); // Adjust size

        // Optional: Add a label
        $label = Label::create('Scan Me to verify')
        ->setTextColor(new \Endroid\QrCode\Color\Color(255, 0, 0))
        ->setAlignment(LabelAlignment::Center);

        // Write QR code to file
        $writer = new PngWriter();
        
        // throw new Exception($writer->write($qrCode, $logo, $label)->getString(), 1);
        
        $qrCodeImage = $writer->write($qrCode, $logo, $label)->getString();

        // Convert the PNG data to base64
        $base64QRCode = "data:image/png;base64,".base64_encode($qrCodeImage);

        // Return the base64-encoded QR code image
        return $base64QRCode;
    } catch (\Throwable $th) {
        throw new Exception("RQRC: ".$th->getMessage(), 1);
        
    }
}
class NRAReceiptPDF extends NraPdf{
    function Footer() {
        
    }
}
/**
 * Generates receipt for payment processed
 * @param mixed $rec receipt information.
 * @return string PDF string for the generated receipt.
 */
function generateReceipt($rec){
    $pdf = new NRAReceiptPDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();

    // print_r($_SESSION);
    $pdf->SetFont('','BI',16);
    $pdf->SetTextColor(255,0,0);
    $pdf->SetXY(160,$pdf->GetY()-5);
    $pdf->write(10,"#: ".str_pad($rec['recordno'],8,'0',STR_PAD_LEFT));
    $pdf->Ln();
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont('','',12);
    $w3 = ($pdf->GetPageWidth() - 20)/3;
    $pdf->SetX(10);
    $pdf->Cell($w3,10,"NRA Recipt Number",0,0,'C');
    $pdf->SetX($w3+10);
    $pdf->Cell($w3,10,"MOP Recipt Number",0,0,'C');
    $pdf->SetX($w3*2+10);
    $pdf->Cell($w3,10,"Bill Number",0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('','I',12);
    $pdf->SetX(10);
    $pdf->Cell($w3,10,$rec['nrarecnbr'],0,0,'C');
    $pdf->SetX($w3+10);
    $pdf->Cell($w3,10,$rec['mopref'],0,0,'C');
    $pdf->SetX($w3*2+10);
    $pdf->Cell($w3,10,$rec['assno'],0,0,'C');

    
    $pdf->SetFont('','',12);
    if($rec['tin']){
        $pdf->Ln(20);
        // $pdf->setX(10);
        $pdf->SetLineStyle([
            'color'=>[0,0,200],
            'dash'=>2
        ]);
        $pdf->SetFillColor(41,21,107);
        $pdf->SetTextColor(255,255,255);
        $pdf->MultiCell(190,10,"TIN: ".$rec['tin']."    Taxpayer: ".$rec['taxpayer']."    MOP: ".$rec['sysfrom'],1,'C',true);
        $pdf->SetLineStyle([
            'color'=>[0,0,20],
            'dash'=>0
        ]);
        $pdf->SetTextColor(0,0,0);
    }

    $pdf->Ln(10);
    if(isset($rec['items'])){
        $pdf->Table($rec['items']['body'],$rec['items']['headers'],$rec['items']['footer'],[
            'color'=>[255,255,255],
            'backcolor'=>[41,21,107]
        ]);
    }

    $pdf->Ln(15);
    $dt = urlencode(base64_encode($rec['recordno']));
    $dt = getModuleUrl('viewreceipt.php?page_direct=&data='.$dt,__DIR__."/../app/modules/itas/");
    $pdf->Image(generateReceiptQrCode(getAbsoluteURL($dt)),75,$pdf->GetY(),50,50,'PNG');

    return $pdf->Output('S','PaymentReceipt.pdf');
}

/**
 * Records payment made and returns the recipt to the caller.
 * @param mixed $db intsance of data base connection
 * @param string $recnbr means of payment receipt number
 * @param string $assnbr system assement number
 * @param float $assamount amount paid
 * @param string $actor payment platform used or system user
 * @param array $assparams assement information to process
 * @throws \Exception
 * @return string PDF string.
 */
function receivePayment($db,string $recnbr,string $assnbr,float $assamount,string $actor,array $assparams,bool $getid = false) : string {
    try{
        // $sql="DROP TABLE IF EXISTS recpay";
        // $stm = $db->prepare($sql);
        // if(!$stm){
        //     throw new Exception("Could not complete your payment try again", 1);
        // }
        // $stm->execute();
        // $sql = "CREATE TABLE recpay(id INT PRIMARY KEY AUTO_INCREMENT, assnbr VARCHAR(20), recnbr VARCHAR(20), sysfrom VARCHAR(20), assamount DECIMAL(25,2),requesttime DATETIME)";
        // $stm=$db->prepare($sql);
        // if(!$stm){
        //     throw new Exception("Could not complete your payment try again", 1);
        // }
        // $stm->execute();

        $assdt = [];
        $total = 0;
        if(str_starts_with($assnbr,"ASY")){
            $stm = $db->prepare("SELECT response,recyear,recser,recnbr,cmptin,cmpname,assoffice FROM asycudaevents where id = :id");
            $stm->bindValue(":id",intval(explode("-",$assnbr)[1]));
            $stm->execute();
            $resu = $stm->fetch(PDO::FETCH_ASSOC);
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
        if(round($total,2) != round($assamount,2)){
            throw new Exception("Payment amount must be same as assement amount ".$total.":".$assamount.":".($total - $assamount));
        }

        $sfrom = explode("-",$recnbr);
        $systemfrom = $sfrom[0];
        switch ($systemfrom) {
            case 'TB':
                $sfrom = "Test Bank";
                break;
            default:
                $sfrom = $actor;
        }
        // $sfrom = "Test Bank";
        $sql = "INSERT INTO recpay SET recnbr=:rec, sysfrom=:sfrom, assnbr=:assnbr, assamount=:assamount,requesttime=:reqtime";
        $stm = $db->prepare($sql);
        if(!$stm){
            throw new Exception("Could not complete your payment try again", 1);
        }
        $stm->bindValue(":rec",$recnbr);
        $stm->bindValue(":sfrom",$sfrom);
        $stm->bindValue(":assnbr",$assnbr);
        $stm->bindValue(":reqtime",date("Y-m-d H:i:s"));
        $stm->bindValue(":assamount",$assamount);
        if(!$stm->execute()){
            throw new Exception("Could not complete your payment try again", 1);
        }

        $finalRecordNo = $db->lastInsertId();

        $assnbr = explode("-",$assnbr);
        if($assnbr[0] == "ASY"){
            $contextOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ),
                'http'=>[
                    'header'=>'Authorization: Basic QVBJX0lUQVM6aXRhczEyMw=='
                ],
            );
            
            // Create a stream context
            $context = stream_context_create($contextOptions);
            
            // Set the stream context as a SOAP option
            $options = array(
                'stream_context' => $context,
                'trace' => 1,
                'exceptions' => true,
            );
            $client = new SoapClient(dirname(__FILE__)."/asywsdl.wsdl",$options);

            try {
                $response = $client->pay([
                    "paymentrequest"=>[
                        'sadref'=>$assparams,
                        'mop'=>[
                            'name'=>$sfrom,
                            'receipt_number'=>$recnbr,
                            'amount'=>$total
                        ]
                        ]
                    ]);
                // print_r($response);
                if($response->paymentresult->error && $response->paymentresult->error->msg){
                    throw new Exception($response->paymentresult->error->msg, 1); 
                }
                $nrasystemrecnbr = $assparams['officecod']." ".date("Y")." ".$response->paymentresult->ser.$response->paymentresult->nbr;
                $nrasystemassnbr = $assparams['decyear']." ".$assparams['decser']." ".$assparams['decnbr']." ".$assparams['officecod'];
                $invoiceRef = implode("-",$assnbr);
                $mopref = $recnbr;
                $processedamount = $assamount;

                $stmm = $db->prepare("update asycudaevents set recser=:recser, recnbr=:recnbr, recyear=:recyer where id = :id");
                $stmm->bindValue(":recser",$response->paymentresult->ser);
                $stmm->bindValue(":recnbr",$response->paymentresult->nbr);
                $stmm->bindValue(":recyer",date("Y"));
                $stmm->bindValue(":id",intval($assnbr[1]));
                $stmm->execute();
                
                if($getid){
                    return $finalRecordNo;
                }else{
                    return generateReceipt([
                        'recordno'=>$finalRecordNo,
                        'nraassemnt'=>$nrasystemassnbr,
                        "nrarecnbr"=>$nrasystemrecnbr,
                        "assno"=>$invoiceRef,
                        "mopref"=>$mopref,
                        "processedamount"=>$processedamount,
                        'items'=>[
                            'headers'=>[
                                'Tax',
                                'Amount'
                            ],
                            'body'=>$assdt,
                            'footer'=>[
                                'Total',
                                number_format($total)
                            ]
                        ],
                        'tin'=>$tin,
                        'taxpayer'=>explode("\n",$taxpayer)[0],
                        'sysfrom'=>$sfrom
                    ]);
                }
            } catch (SoapFault $fault) {
                // print_r($fault);
                echo "Request: ".$client->__getLastRequest();
                echo "Response: ".$client->__getLastResponse();
                echo "<br><br>Request Headers: ".$client->__getLastRequestHeaders();
                echo "<br><br>Response Headers: ".$client->__getLastResponseHeaders();
                throw new Exception("Error: {$fault->faultcode}, {$fault->faultstring} {$fault->getMessage()}");
            }catch(Exception $er){
                throw new Exception($er->getMessage());
            }
        }
    }catch(Exception $eer){
        throw new Exception($eer->getMessage());
    }
    return "";
}
/**
 * This function will record ASYCUDA assement requested by an actor.
 * @param mixed $db database connection handle
 * @param string $assnbr ASYCUDA assement number e.g 12
 * @param string $assser ASYCUDA assement serial e.g A
 * @param string $assoffice ASYCUDA Customs office e.g SLFQE
 * @param string $assyr ASYCUDA assement year e.g 2024
 * @param string $effector Bank or login user who is doing the changes.
 * @param string $regnbr ASYCUDA assement registration number. e.g 1
 * @param string $regser ASYCUDA assement registration serial. e.g C
 * @param string $instanceid ASYCUDA SAD instance id
 * @param string $resp ASYCUDA Assessment info including taxes to pay
 * @throws \Exception
 * @return string
 */
function recordASYCUDARequestWithRegandResponse($db,string $assnbr,string $assser,string $assoffice,string $assyr,string $effector,string $regnbr,string $regser, string $instanceid,$resp,string $comtin = "",string $compnam = ""): string
{
    // $sql="DROP TABLE IF EXISTS asycudaevents";
    // $stm = $db->prepare($sql);
    // if(!$stm){
    //     throw new Exception("Could not log your request try again", 1);
    // }
    // $stm->execute();
    // $sql = "CREATE TABLE asycudaevents(id INT PRIMARY KEY AUTO_INCREMENT, evt_actor VARCHAR(20), assnbr VARCHAR(15), assser VARCHAR(5), assyr VARCHAR(9), assoffice VARCHAR(15),regser VARCHAR(5),regnbr VARCHAR(15),recser VARCHAR(5), recnbr VARCHAR(5), recyear VARCHAR(5), instanceid varchar(50),requesttime DATETIME, response TEXT,curstatus VARCHAR(20),cmptin VARCHAR(20),cmpname VARCHAR(200))";
    // $stm=$db->prepare($sql);
    // if(!$stm){
    //     throw new Exception("Could not log your request try again", 1);
    // }
    // $stm->execute();
    $sql = "SELECT * FROM asycudaevents WHERE assnbr = :assnbr AND assser = :assser AND assyr = :assyr AND assoffice = :assoffice";
    $stm = $db->prepare($sql);
    if(!$stm){
        throw new Exception("Could not log your request try again", 1);
    }
    $stm->bindValue(':assnbr',$assnbr);
    $stm->bindValue(':assser',$assser);
    $stm->bindValue(':assyr',$assyr);
    $stm->bindValue(':assoffice',$assoffice);
    if(!$stm->execute()){
        throw new Exception("Could not log your request try again", 1);
    }
    $stm = $stm->fetchAll();
    if(count($stm) > 0){
        $stm = $stm[0];
        if($stm['curstatus'] == "paid"){
            throw new Exception("This Assement has already been paid", 1);
        }else{
            throw new Exception("Payment for this Assement is being processed", 1);
        }
    }
    $sql = "INSERT INTO asycudaevents SET evt_actor = :evactor, assnbr = :assnbr, assser = :assser, assyr = :assyr, assoffice = :assoffice, requesttime = :reqtime, curstatus = 'CREATED',regnbr = :regnbr, regser = :regser, instanceid = :instanceid, response = :resp";
    if($compnam || $comtin){
        $sql = "INSERT INTO asycudaevents SET evt_actor = :evactor, assnbr = :assnbr, assser = :assser, assyr = :assyr, assoffice = :assoffice, requesttime = :reqtime, curstatus = 'CREATED',regnbr = :regnbr, regser = :regser, instanceid = :instanceid, response = :resp,cmptin=:cmptin, cmpname = :cmpname";
    }
    $stm = $db->prepare($sql);

    if(!$stm){
        throw new Exception("Could not log your request try again", 1);
    }

    $stm->bindValue(':assnbr',$assnbr);
    $stm->bindValue(':assser',$assser);
    $stm->bindValue(':assyr',$assyr);
    $stm->bindValue(':assoffice',$assoffice);
    $stm->bindValue(':evactor',$effector);
    $stm->bindValue(':regnbr',$regnbr);
    $stm->bindValue(':regser',$regser);
    $stm->bindValue(':instanceid',$instanceid);
    $stm->bindValue(':resp',$resp);
    $stm->bindValue(':reqtime',date("Y-m-d H:i:s"));

    if($compnam || $comtin){
        $stm->bindValue(':cmptin',$comtin);
        $stm->bindValue(':cmpname',$compnam);
    }

    if(!$stm->execute()){
        throw new Exception("Could not log your request try again", 1);
    }

    $id = $db->lastInsertId();

    $id = str_pad($id,5,"0",STR_PAD_LEFT);
    $id = "ASY-".$id;
    return $id;
}

function getASYCUDAAssesmentInfo(string $ast_ser,string $ast_office,string $ast_nbr,string $ast_ayr,string $user = ""):array{

    $error = "";
    $assdt = [];
    $params = [];

    try {
        require __DIR__."/nrapay/asycuda/config.php";
        $odb = new Ocidb([
            "connectionstring"=>$ASYDB,
            "username"=>$ASYUSER,
            "password"=>$ASYPASS
        ]);
        $sql = "SELECT
                ref_tax.tax_dsc tax_dsc,
                tax.tax_amt ass_amt,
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
                ref_tax.tax_dsc tax_dsc,
                tax.tax_amt ass_amt,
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
        oci_bind_by_name($stmt, ":astser", $ast_ser);
        oci_bind_by_name($stmt, ":office", $ast_office);
        oci_bind_by_name($stmt, ":astnbr", $ast_nbr);
        oci_bind_by_name($stmt, ":astyr", $ast_ayr);
    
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
                    "decyear"=>$sad['DEC_REF_YER'],
                    "assnbr"=>$sad['IDE_AST_NBR'],
                    "assser"=>$sad['IDE_AST_SER'],
                    "assyer"=>$sad['AST_AYR'],
                    "instanceid"=>$sad['INSTANCEID']
                ];
                $nam = $sad['CMP_CON_NAM'];
                if($nam instanceof OCILob){
                    $nam = $nam->load();
                    $nam = substr($nam, 0 , 200);
                }
                $params['SYSAssNBR'] = recordASYCUDARequestWithRegandResponse(new PDO($DRIVER,$DBUSER,$DBPASSWORD),$sad['IDE_AST_NBR'],$sad['IDE_AST_SER'],$sad['IDE_CUO_COD'],$sad['AST_AYR'],$user,$sad['IDE_REG_NBR'],$sad['IDE_REG_SER'], $sad['INSTANCEID'],json_encode($assdt),$sad['CMP_CON_COD'],$nam);
            }else{
                throw new Exception("SAD instance not found",1);
            }
        }else{
            throw new Exception("Assesment not found",1);
        }
        // $error = $assstatus;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
    return [
        "error" => $error,
        "assesment"=>$assdt,
        "assinfo"=>$params
    ];
}