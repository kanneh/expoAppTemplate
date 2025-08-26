<?php 
    require "config.php";
    $db = new PDO($DRIVER,$DBUSER,$DBPASSWORD);
    $error = "";
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        // print_r($_POST);
        try {
            $st = $db->prepare("INSERT INTO nameform SET fullname=:fullname");
            $st->bindValue(":fullname",$_POST['fullname']);
            $st->execute();
            header("Location: ".getModuleUrl(""));
        } catch (\Exception $th) {
            $error = $th->getMessage();
        }
    }
    $st= $db->query("Select * FROM nameform");
    $names = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="offset-md-3 col-md-6 mt-5">
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
    <table id="table">
        <thead>
            <tr>
                <th>Full Name</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($names as $name): ?>
                <tr>
                    <td><?php echo $name['fullname']; ?></td>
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
            buttons:[
                'excel','pdf',
                {extends:'csv',text:"New Name",action:function(ev,api,conf){
                    $("#panel").html(`
                    <form method="post">
                        <label>Full Name</label>
                        <input type="text" name="fullname" class="form-control"/>
                    </form>
                    `).dialog({
                        title:"New Name",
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
            ]
        });
    })
</script>