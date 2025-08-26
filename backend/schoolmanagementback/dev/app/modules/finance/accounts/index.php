<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    require __DIR__.'/models.php';
    unset($_POST['KACTION']);
    if(!$currentUser->has("financeadmin")){
        echo json_encode([]);
    }
    else{
        $mdvaccounts->process($_POST)->json();
    }
    exit();
}

?>

<div class="col-md-12">
    <div class="h3 border-bottom text-center">Accounts</div>
    <table class="table" id="nrapaymentdashboard">
        <thead>
            <tr>
                <th>Id</th>
                <th>Account Title</th>
                <th>Category</th>
                <th>Type</th>
                <th>Report On</th>
                <th>P&L Section</th>
                <th>Cash Flow Section</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <script>
        window.addEventListener("load",function(){
            $("#nrapaymentdashboard").dataTable({
                ajax:{
                    method:"POST",
                    url:"<?php echo getModuleUrl('accounts/index.php?page_direct=',__DIR__."/../"); ?>"
                },
                serverSide:true,
                columns:[
                    {data:"id",visible:false}
                    ,{data:"title"}
                    ,{data:"category"}
                    ,{data:"type"}
                    ,{data:"reporton"}
                    ,{data:"plsection"}
                    ,{data:"oncfds"}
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
                        }
                    }
                ]
            });
        })
    </script>
</div>
