<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    require __DIR__.'/../models.php';
    unset($_POST['KACTION']);
    if(!$currentUser->has("asycudapaymentadmin") && !$currentUser->has("itaspaymentadmin")){
        $mdRecPay->WHERE("assnbr Not like '%ASY%' AND assnbr Not like '%ITA%'"); 
    }
    $mdRecPay->process($_POST)->json();
    exit();
}

?>

<div class="col-md-12">
    <div class="h3 border-bottom text-center">Payment Receipts</div>
    <table class="table" id="nrapaymentdashboard">
        <thead>
            <tr>
                <th>Receipt Number</th>
                <th>Payment Date</th>
                <th>MOP</th>
                <th>MOP Receipt Number</th>
                <th>Assesment Number</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <script>
        window.addEventListener("load",function(){
            $("#nrapaymentdashboard").dataTable({
                ajax:{
                    method:"POST",
                    url:"<?php echo getModuleUrl('includes/dashboards/nradashboard.php?page_direct=',__DIR__."/../../"); ?>"
                },
                serverSide:true,
                columns:[
                    {data:"id"}
                    ,{data:"paymenttime"}
                    ,{data:"mop"}
                    ,{data:"receiptnumber"}
                    ,{data:"assessmentnumber"}
                    ,{data:"amountpaid",render:function(dt,type,conf){
                        return accountingValue(dt);
                    }}
                ],
                dom:"QflBtips",
                select:true,
                buttons:[
                    {
                        extend:"collection",
                        text:"Eport Table",
                        buttons:[
                            'excel',
                            'pdf'
                        ]
                    },
                    {
                        text:'view Receipt',
                        action:function(ev,api,conf){
                            let item = api.rows({selected:true}).data();
                            if(item.length == 0 || item.length != 1){
                                alert("You must select one receipt");
                                return;
                            }
                            item = item[0];
                            window.open("<?php echo getModuleUrl('viewreceipt.php?page_direct=',__DIR__."/../../"); ?>&data="+encodeURIComponent(btoa(item.id)),"nrarecepit");
                        }
                    }
                ]
            })
        })
    </script>
</div>
