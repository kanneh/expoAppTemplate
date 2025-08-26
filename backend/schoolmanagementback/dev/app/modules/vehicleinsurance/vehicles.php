<?php 
    require "config.php";
    $db = new PDO($DRIVER,$DBUSER,$DBPASSWORD);
    $error = "";
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        // print_r($_POST);
        try {
            if(isset($_POST['remove'])){
                $st = $db->prepare("DELETE FROM vehicles WHERE id=:id");
                $st->bindValue(":id",$_POST['id']);
                $st->execute();
                header("Location: ".getModuleUrl("vehicles.php"));
                exit();
            }
            if(isset($_POST['update'])){
                $st = $db->prepare("UPDATE vehicles SET regno=:regno, chasisno=:chasisno, vtype=:vtype, vclass=:vclass, vcolor=:vcolor, vmodel=:vmodel, vyear=:vyear, vowner=:vowner WHERE id=:id");
                $st->bindValue(":regno",$_POST['regno']);
                $st->bindValue(":chasisno",$_POST['chasisno']);
                $st->bindValue(":vclass",$_POST['vclass']);
                $st->bindValue(":vtype",$_POST['vtype']);
                $st->bindValue(":vcolor",$_POST['vcolor']);
                $st->bindValue(":vmodel",$_POST['vmodel']);
                $st->bindValue(":vyear",$_POST['vyear']);
                $st->bindValue(":vowner",$_POST['vowner']);
                $st->bindValue(":id",$_POST['id']);
                $st->execute();
                header("Location: ".getModuleUrl("vehicles.php"));
                exit();
            }
            $st = $db->prepare("INSERT INTO vehicles SET regno=:regno, chasisno=:chasisno, vtype=:vtype, vclass=:vclass, vcolor=:vcolor, vmodel=:vmodel, vyear=:vyear, vowner=:vowner");
            $st->bindValue(":regno",$_POST['regno']);
            $st->bindValue(":chasisno",$_POST['chasisno']);
            $st->bindValue(":vclass",$_POST['vclass']);
            $st->bindValue(":vtype",$_POST['vtype']);
            $st->bindValue(":vcolor",$_POST['vcolor']);
            $st->bindValue(":vmodel",$_POST['vmodel']);
            $st->bindValue(":vyear",$_POST['vyear']);
            $st->bindValue(":vowner",$_POST['vowner']);
            $st->execute();
            header("Location: ".getModuleUrl("vehicles.php"));
        } catch (\Exception $th) {
            $error = $th->getMessage();
        }
    }
    $st= $db->query("Select v.*, o.fullname ownername FROM vehicles v left join customers o on v.vowner = o.id");
    $data = $st->fetchAll(PDO::FETCH_ASSOC);

    $st1= $db->query("Select id,fullname FROM customers order by fullname");
    $customers = $st1->fetchAll(PDO::FETCH_ASSOC);

    $st2= $db->query("Select vtype FROM vehicletypes order by vtype");
    $vehicletypes = $st2->fetchAll(PDO::FETCH_ASSOC);

    $st3= $db->query("Select vclass FROM vehicleclass order by vclass");
    $vehicleclasses = $st3->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="offset-md-2 col-md-8 mt-5">
    <div class="h3 border-bottom text-center mb-2">Vehicles</div>
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
    <table id="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Registration No</th>
                <th>Chasis No</th>
                <th>Class</th>
                <th>Type</th>
                <th>Color</th>
                <th>Model</th>
                <th>Year</th>
                <th>Owner ID</th>
                <th>Owner Name</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data as $element): ?>
                <tr>
                    <td><?php echo $element['id']; ?></td>
                    <td><?php echo $element['regno']; ?></td>
                    <td><?php echo $element['chasisno']; ?></td>
                    <td><?php echo $element['vclass']; ?></td>
                    <td><?php echo $element['vtype']; ?></td>
                    <td><?php echo $element['vcolor']; ?></td>
                    <td><?php echo $element['vmodel']; ?></td>
                    <td><?php echo $element['vyear']; ?></td>
                    <td><?php echo $element['vowner']; ?></td>
                    <td><?php echo $element['ownername']; ?></td>
                    <td><?php echo $element['vstatus']; ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
    <div id="panel"></div>
</div>
<script>
    let winWidth,winHeight;

    window.addEventListener("load",function(){
        winWidth = window.innerWidth - 20;
        winHeight = window.innerHeight - 100;
        // log(winHeight);


        $("#table").dataTable({
            dom:"QBfltips",
            select:true,
            responsive:true,
            buttons:[
                'excel','pdf'
                ,{extends:'csv',text:"Add Vehicle",action:function(ev,api,conf){
                    $("#panel").html(`
                    <form method="post">
                        <div class="mb-2">
                            <label>Registration Number</label>
                            <input type="text" name="regno" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Chasis Number</label>
                            <input type="text" name="chasisno" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Color</label>
                            <input type="text" name="vcolor" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Model</label>
                            <input type="text" name="vmodel" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Year</label>
                            <input type="text" name="vyear" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Class</label>
                            <input type="text" name="vclass" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Type</label>
                            <input type="text" name="vtype" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Owner</label>
                            <input type="text" name="vowner" class="form-control"/>
                        </div>
                    </form>
                    `).dialog({
                        title:"New Vehicle",
                        width:Math.min(500,winWidth),
                        height:winHeight,
                        buttons:{
                            Save:function(){
                                $("#panel form")[0].submit();
                            },
                            Cancel:function(){
                                $("#panel").html(``).dialog("destroy");
                            }
                        }
                    });
                    new AutoComplete({
                        selector:$("#panel input[name='vtype']")[0],
                        items:<?php echo json_encode($vehicletypes); ?>,
                        textField:"vtype",
                        valueField:"vtype"
                    });
                    new AutoComplete({
                        selector:$("#panel input[name='vowner']")[0],
                        items:<?php echo json_encode($customers); ?>,
                        textField:"fullname",
                        valueField:"id"
                    });
                    new AutoComplete({
                        selector:$("#panel input[name='vclass']")[0],
                        items:<?php echo json_encode($vehicleclasses); ?>,
                        textField:"vclass",
                        valueField:"vclass"
                    });
                }}
                ,{extends:'csv',text:"Update Vehicle",action:function(ev,api,conf){
                    let item = api.rows({selected:true}).data();
                    // log(item);
                    if(item.length == 0){
                        alert("You need to select one row");
                        return;
                    }
                    item = item[0];
                    $("#panel").html(`
                    <form method="post">
                        <label>Vehicle Type</label>
                        <input type="hidden" value="${item.id}" name="id"/>
                        <input type="hidden" value="${item.id}" name="update"/>
                        <div class="mb-2">
                            <label>Registration Number</label>
                            <input type="text" value="${item.regno}" name="regno" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Chasis Number</label>
                            <input type="text" value="${item.chasisno}" name="chasisno" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Color</label>
                            <input type="text" value="${item.vcolor}" name="vcolor" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Model</label>
                            <input type="text" value="${item.vmodel}" name="vmodel" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Year</label>
                            <input type="text" value="${item.vyear}" name="vyear" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Class</label>
                            <input type="text" name="vclass" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Type</label>
                            <input type="text" name="vtype" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Owner</label>
                            <input type="text" name="vowner" class="form-control"/>
                        </div>
                    </form>
                    `).dialog({
                        title:"Change Vehicle Info",
                        width:Math.min(500,winWidth),
                        height:winHeight,
                        buttons:{
                            Save:function(){
                                $("#panel form")[0].submit();
                            },
                            Cancel:function(){
                                $("#panel").html(``).dialog("destroy");
                            }
                        }
                    });
                    new AutoComplete({
                        selector:$("#panel input[name='vtype']")[0],
                        items:<?php echo json_encode($vehicletypes); ?>,
                        textField:"vtype",
                        valueField:"vtype",
                        prevalues:item.vtype
                    });
                    new AutoComplete({
                        selector:$("#panel input[name='vowner']")[0],
                        items:<?php echo json_encode($customers); ?>,
                        textField:"fullname",
                        valueField:"id",
                        prevalues:item.vowner
                    });
                    new AutoComplete({
                        selector:$("#panel input[name='vclass']")[0],
                        items:<?php echo json_encode($vehicleclasses); ?>,
                        textField:"vclass",
                        valueField:"vclass",
                        prevalues:item.vclass
                    });
                }}
                ,{extends:'csv',text:"Remove Vehicle",action:function(ev,api,conf){
                    let item = api.rows({selected:true}).data();
                    // log(item);
                    if(item.length == 0){
                        alert("You need to select one row");
                        return;
                    }
                    item = item[0];
                    $("#panel").html(`
                    <form method="post">
                        <label>Vehicle Type</label>
                        <input type="hidden" value="${item.id}" name="id"/>
                        <input type="hidden" value="${item.id}" name="remove"/>
                        <div class="mb-2">
                        Are you sure you want to delete the selected record?
                        </div>
                    </form>
                    `).dialog({
                        title:"Delete Vehicle Info",
                        width:Math.min(500,winWidth),
                        height:winHeight,
                        buttons:{
                            Save:function(){
                                $("#panel form")[0].submit();
                            },
                            Cancel:function(){
                                $("#panel").html(``).dialog("destroy");
                            }
                        }
                    })
                }}
            ],
            columns:[
                {data:"id",visible:false}
                ,{data:"regno"}
                ,{data:"chasisno"}
                ,{data:"vclass"}
                ,{data:"vtype"}
                ,{data:"vcolor"}                                
                ,{data:"vmodel"}                                
                ,{data:"vyear"}                                
                ,{data:"vowner",visible:false}                                
                ,{data:"ownername"}                                
                ,{data:"vstatus"}                                
            ]
        });
    })
</script>