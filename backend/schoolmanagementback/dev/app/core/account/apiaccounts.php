<?php
if(!$currentUser->has("useradmin")){
    header("location: ".getCoreUrl("403.php"));
    exit();
}
if($_SERVER['REQUEST_METHOD'] == "POST"){
    require __DIR__.'/../models.php';
    if(isset($_POST['KACTION'])){
        if(isset($_POST['access'])){
            $_POST['access'] = json_encode($_POST['access']);
        }elseif(isset($_POST['username'])){
            $_POST['access'] = json_encode([]);
        }
        if(isset($_POST['modify'])){
            $_POST['modify'] = json_encode($_POST['modify']);
        }elseif(isset($_POST['username'])){
            $_POST['modify'] = json_encode([]);
        }
        if(isset($_POST['own'])){
            $_POST['own'] = json_encode($_POST['own']);
        }elseif(isset($_POST['username'])){
            $_POST['own'] = json_encode([]);
        }

        if(isset($_POST['username'])){
            $_POST['apikey'] = AuthGetApiKey($_POST['username'],$_POST['password']);
        }
        
        if(isset($_POST['password'])){
            $_POST['password'] = hashPassword($_POST['password']);
        }
    }
    $mdApiAccounts->process($_POST)->json();
    exit();
}
$roles = include(__DIR__."/apis.php");
if(!$roles){
    $roles = [];
}
$mds = scandir(__DIR__."/../../modules");
foreach ($mds as $mdd) {
    if($mdd != "." && $mdd != ".."){
        $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
        $mddash = __DIR__."/../../modules/".$mdd."/apis.php";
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
    <div class="h3 text-center">Api Users</div>
    <table class="table" id="coreUserTable">
        <thead>
            <tr>
                <th>Id</th> 
                <th>Username</th> 
                <th>API Key</th> 
                <th>Access</th> 
                <th>Modify</th> 
                <th>Own</th> 
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <script>
        let newEditor,editor;
        let permissions = <?php echo json_encode($roles); ?>;
        window.addEventListener("load",function(){
            newEditor = new KCSLEditor({
                ajax: "<?php echo BASEURL ?>/core/account/apiaccounts.php",
                fields:[
                    {
                        name:"username",
                        label: "Username"
                    },
                    {
                        name:"password",
                        label: "Password"
                    },
                    {
                        name:"access",
                        label: "Has Access",
                        type: "checkbox",
                        options:permissions
                    },
                    {
                        name:"modify",
                        label: "Can Modify",
                        type: "checkbox",
                        options:permissions
                    },
                    {
                        name:"own",
                        label: "Owns",
                        type: "checkbox",
                        options:permissions
                    }
                ],
                table:"#coreUserTable",
                title:"New Api User"
            });
            passwordEditor = new KCSLEditor({
                ajax: "<?php echo BASEURL ?>/core/account/apiaccounts.php",
                fields:[
                    {
                        name:"password",
                        label: "Password"
                    }
                ],
                table:"#coreUserTable",
                title:"Reset Api User Password"
            });
            $("#coreUserTable").dataTable({
                ajax:{
                    method:"POST",
                    url:"<?php echo BASEURL ?>/core/account/apiaccounts.php"
                },
                columns:[
                    {data:"id",visible:false}
                    ,{data:"username"}
                    ,{data:"apikey"}
                    ,{data:"access",render:function(dt,row,meta){
                        return JSON.parse(dt);
                    }}
                    ,{data:"modify",render:function(dt,row,meta){
                        return JSON.parse(dt);
                    }}
                    ,{data:"own",render:function(dt,row,meta){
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
                        ,text:"New Api User"
                    },
                    {
                        extend:"medelete"
                        ,editor:newEditor
                        ,text:"Delete Api User"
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