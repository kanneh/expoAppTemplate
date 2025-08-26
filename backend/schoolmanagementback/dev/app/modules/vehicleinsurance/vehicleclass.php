<?php 
    require "config.php";
    $db = new PDO($DRIVER,$DBUSER,$DBPASSWORD);
    $error = "";
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        // print_r($_POST);
        try {
            if(isset($_POST['remove'])){
                $st = $db->prepare("DELETE FROM vehicleclass WHERE id=:id");
                $st->bindValue(":id",$_POST['id']);
                $st->execute();
                header("Location: ".getModuleUrl("vehicleclass.php"));
                exit();
            }
            if(isset($_POST['update'])){
                $st = $db->prepare("UPDATE vehicleclass SET vclass=:vclass WHERE id=:id");
                $st->bindValue(":vclass",$_POST['vclass']);
                $st->bindValue(":id",$_POST['id']);
                $st->execute();
                header("Location: ".getModuleUrl("vehicleclass.php"));
                exit();
            }
            $st = $db->prepare("INSERT INTO vehicleclass SET vclass=:vclass");
            $st->bindValue(":vclass",$_POST['vclass']);
            $st->execute();
            header("Location: ".getModuleUrl("vehicleclass.php"));
        } catch (\Exception $th) {
            $error = $th->getMessage();
        }
    }
    $st= $db->query("Select * FROM vehicleclass");
    $names = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="offset-md-3 col-md-6 mt-5">
    <div class="h3 border-bottom text-center mb-2">Vehicle Class</div>
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
    <table id="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Vehicle Class</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($names as $name): ?>
                <tr>
                    <td><?php echo $name['id']; ?></td>
                    <td><?php echo $name['vclass']; ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
    <div id="panel"></div>
</div>
<script>
    window.addEventListener("load",function(){
        $("#table").dataTable({
            dom:"Bfltips",
            select:true,
            buttons:[
                'excel','pdf'
                ,{extends:'csv',text:"Add Vehicle Class",action:function(ev,api,conf){
                    $("#panel").html(`
                    <form method="post">
                        <label>Vehicle Class</label>
                        <input type="text" name="vclass" class="form-control"/>
                    </form>
                    `).dialog({
                        title:"New Vehicle Class",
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
                ,{extends:'csv',text:"Update Vehicle Class",action:function(ev,api,conf){
                    let item = api.rows({selected:true}).data();
                    // log(item);
                    if(item.length == 0){
                        alert("You need to select one row");
                        return;
                    }
                    item = item[0];
                    $("#panel").html(`
                    <form method="post">
                        <label>Vehicle Class</label>
                        <input type="hidden" value="${item.id}" name="id"/>
                        <input type="hidden" value="${item.id}" name="update"/>
                        <input type="text" value="${item.vclass}" name="vclass" class="form-control"/>
                    </form>
                    `).dialog({
                        title:"Change Vehicle Class Info",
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
                ,{extends:'csv',text:"Remove Vehicle Class",action:function(ev,api,conf){
                    let item = api.rows({selected:true}).data();
                    // log(item);
                    if(item.length == 0){
                        alert("You need to select one row");
                        return;
                    }
                    item = item[0];
                    $("#panel").html(`
                    <form method="post">
                        <input type="hidden" value="${item.id}" name="id"/>
                        <input type="hidden" value="${item.id}" name="remove"/>
                        <div class="mb-2">
                        Are you sure you want to delete the selected record?
                        </div>
                    </form>
                    `).dialog({
                        title:"Delete Vehicle Class Info",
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
                ,{data:"vclass"}
            ]
        });
    })
</script>