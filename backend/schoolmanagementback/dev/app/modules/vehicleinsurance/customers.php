<?php 
    require "config.php";
    $db = new PDO($DRIVER,$DBUSER,$DBPASSWORD);
    $error = "";
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        // print_r($_POST);
        try {
            if(isset($_POST['remove'])){
                $st = $db->prepare("DELETE FROM customers WHERE id=:id");
                $st->bindValue(":id",$_POST['id']);
                $st->execute();
                header("Location: ".getModuleUrl("customers.php"));
                exit();
            }
            if(isset($_POST['update'])){
                $st = $db->prepare("UPDATE customers SET fullname=:fullname, email=:email, mobile=:mobile, contact=:contact WHERE id=:id");
                $st->bindValue(":fullname",$_POST['fullname']);
                $st->bindValue(":email",$_POST['email']);
                $st->bindValue(":mobile",$_POST['mobile']);
                $st->bindValue(":contact",$_POST['contact']);
                $st->bindValue(":id",$_POST['id']);
                $st->execute();
                header("Location: ".getModuleUrl("customers.php"));
                exit();
            }
            $st = $db->prepare("INSERT INTO customers SET fullname=:fullname, email=:email, mobile=:mobile, contact=:contact");
            $st->bindValue(":fullname",$_POST['fullname']);
            $st->bindValue(":email",$_POST['email']);
            $st->bindValue(":mobile",$_POST['mobile']);
            $st->bindValue(":contact",$_POST['contact']);
            $st->execute();
            header("Location: ".getModuleUrl("customers.php"));
        } catch (\Exception $th) {
            $error = $th->getMessage();
        }
    }
    $st= $db->query("Select * FROM customers");
    $data = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="offset-md-2 col-md-8 mt-5">
    <div class="h3 border-bottom text-center mb-2">Customers</div>
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
    <table id="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data as $element): ?>
                <tr>
                    <td><?php echo $element['id']; ?></td>
                    <td><?php echo $element['fullname']; ?></td>
                    <td><?php echo $element['email']; ?></td>
                    <td><?php echo $element['mobile']; ?></td>
                    <td><?php echo $element['contact']; ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
    <div id="panel"></div>
</div>
<script>
    window.addEventListener("load",function(){
        $("#table").dataTable({
            dom:"QBfltips",
            select:true,
            responsive:true,
            buttons:[
                'excel','pdf'
                ,{extends:'csv',text:"Add Customer",action:function(ev,api,conf){
                    $("#panel").html(`
                    <form method="post">
                        <div class="mb-2">
                            <label>Full Name</label>
                            <input type="text" name="fullname" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input type="text" name="email" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Mobile Number</label>
                            <input type="text" name="mobile" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Contact Address</label>
                            <input type="text" name="contact" class="form-control"/>
                        </div>
                    </form>
                    `).dialog({
                        title:"New Customer",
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
                ,{extends:'csv',text:"Update Customer",action:function(ev,api,conf){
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
                            <label>Full Name</label>
                            <input type="text" value="${item.fullname}" name="fullname" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input type="text" value="${item.email}" name="email" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Mobile Number</label>
                            <input type="text" value="${item.mobile}" name="mobile" class="form-control"/>
                        </div>
                        <div class="mb-2">
                            <label>Contact Address</label>
                            <input type="text" value="${item.contact}" name="contact" class="form-control"/>
                        </div>
                    </form>
                    `).dialog({
                        title:"Change Customer Info",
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
                ,{extends:'csv',text:"Remove Customer",action:function(ev,api,conf){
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
                        title:"Delete Customer Info",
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
                ,{data:"fullname"}
                ,{data:"email"}
                ,{data:"mobile"}
                ,{data:"contact"}
            ]
        });
    })
</script>