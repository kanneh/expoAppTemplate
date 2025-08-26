<?php
if(!$currentUser->has("useradmin")){
    header("location: ".getCoreUrl("403.php"));
    exit();
}
if($_SERVER['REQUEST_METHOD'] == "POST"){
    require __DIR__.'/../models.php';
    if(isset($_POST['KACTION'])){
        if(isset($_POST['roles'])){
            $_POST['roles'] = json_encode($_POST['roles']);
        }elseif(isset($_POST['fullname'])){
            $_POST['roles'] = json_encode([]);
        }
        if(isset($_POST['password'])){
            $_POST['password'] = hashPassword($_POST['password']);
        }
    }
    $mdAccounts->process($_POST)->json();
    exit();
}
$roles = include(__DIR__."/roles.php");
if(!$roles){
    $roles = [];
}
$mds = scandir(__DIR__."/../../modules");
foreach ($mds as $mdd) {
    if($mdd != "." && $mdd != ".."){
        $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
        $mddash = __DIR__."/../../modules/".$mdd."/roles.php";
        if(file_exists($mddash)){
            include $mdconf;
            $mdroles = include($mddash);
            foreach($mdroles as $role){
                if(isset($role['text']) || isset($role['value'])) {
                    $role['text'] = $role['text']??$role['value'];
                    $role['value'] = $role['value']??$role['text'];
                    $roles[] = $role;
                }
            }
        }
    }
}

?>
<div class="offset-md-2 col-md-8">
    <div class="h3 text-center">User Accounts</div>
    <table class="table" id="coreUserTable">
        <thead>
            <tr>
                <th>Id</th> 
                <th>Username</th> 
                <th>Fullname</th> 
                <th>Email</th> 
                <th>Roles</th> 
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <script>
        let newEditor,editor;
        let permissions = <?php echo json_encode($roles); ?>;
        window.addEventListener("load",function(){
            newEditor = new KCSLEditor({
                ajax: "<?php echo BASEURL ?>/core/account/accounts.php",
                fields:[
                    {
                        name:"fullname",
                        label: "Full Name"
                    },
                    {
                        name:"email",
                        label: "Email"
                    },
                    {
                        name:"username",
                        label: "Username"
                    },
                    {
                        name:"password",
                        label: "Password"
                    },
                    {
                        name:"roles",
                        label: "Roles",
                        type: "checkbox",
                        options:permissions
                    }
                ],
                table:"#coreUserTable",
                title:"New User"
            });
            passwordEditor = new KCSLEditor({
                ajax: "<?php echo BASEURL ?>/core/account/accounts.php",
                fields:[
                    {
                        name:"fullname",
                        label: "Full Name",
                        attr:{readonly:"readonly"}
                    },
                    {
                        name:"username",
                        label: "Username",
                        attr:{readonly:"readonly"}
                    },
                    {
                        name:"password",
                        label: "Password"
                    }
                ],
                table:"#coreUserTable",
                title:"Reset User Password"
            });
            editor = new KCSLEditor({
                ajax: "<?php echo BASEURL ?>/core/account/accounts.php",
                fields:[
                    {
                        name:"fullname",
                        label: "Full Name"
                    },
                    {
                        name:"email",
                        label: "Email"
                    },
                    {
                        name:"roles",
                        label: "Roles",
                        type: "checkbox",
                        options:permissions
                    }
                ],
                table:"#coreUserTable",
                title:"Edit User"
            });
            $("#coreUserTable").dataTable({
                ajax:{
                    method:"POST",
                    url:"<?php echo BASEURL ?>/core/account/accounts.php"
                },
                columns:[
                    {data:"id",visible:false}
                    ,{data:"username"}
                    ,{data:"fullname"}
                    ,{data:"email"}
                    ,{data:"roles",render:function(dt,row,meta){
                        return JSON.parse(dt);
                    }}
                ],
                dom:"QflBtips",
                select:true,
                buttons:[
                    {
                        extend:"collection",
                        text:"Export Table",
                        buttons:[
                            'excel',
                            'pdf'
                        ]
                    },
                    {
                        extend:"mecreate"
                        ,editor:newEditor
                        ,text:"New User"
                    },
                    {
                        extend:"meupdate"
                        ,editor:editor
                        ,text:"Edit User"
                    },
                    {
                        extend:"medelete"
                        ,editor:editor
                        ,text:"Delete User"
                    },
                    {
                        extend:"meupdate"
                        ,editor:passwordEditor
                        ,text:"Reset Password"
                    }
                ]
            });
        })
    </script>
</div>