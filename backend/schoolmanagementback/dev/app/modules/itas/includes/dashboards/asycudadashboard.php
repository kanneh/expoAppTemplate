<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    require __DIR__.'/../models.php';
    unset($_POST['KACTION']);
    if(!$currentUser->has("asycudapaymentadmin")){
        $mdAsyAss->WHERE("assnbr = 0"); 
    }
    $mdAsyAss->process($_POST)->json();
    exit();
}

?>

<div class="col-md-12">
    <div class="h3 border-bottom text-center">ASYCUDA ASSESSMENTS</div>
    <table class="table" id="asycudadashboard">
        <thead>
            <tr>
                <th>ID</th>
                <th>Effector</th>
                <th>Assessment Number</th>
                <th>Assessment Serial</th>
                <th>Assessment Year</th>
                <th>Assessment Office</th>
                <th>Registration Serial</th>
                <th>Registration Number</th>
                <th>Status</th>
                <th>Request Time</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <script>
        window.addEventListener("load",function(){
            $("#asycudadashboard").dataTable({
                ajax:{
                    method:"POST",
                    url:"<?php echo getModuleUrl('includes/dashboards/asycudadashboard.php?page_direct=',__DIR__."/../../"); ?>"
                },
                serverSide:true,
                columns:[
                    {data:"id"}
                    ,{data:"requestby"}
                    ,{data:"assesmentnumber"}
                    ,{data:"assesmentserial"}
                    ,{data:"assesmentyear"}
                    ,{data:"assesmentoffice"}
                    ,{data:"registrationserial"}
                    ,{data:"registrationnumber"}
                    ,{data:"currentstatus"}
                    ,{data:"requesttime"}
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
                    }
                ]
            })
        })
    </script>
</div>
