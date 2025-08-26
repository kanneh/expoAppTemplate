<div class="row page-titles mx-0">
    <div class="col p-md-0">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
            <li class="breadcrumb-item active"><a href="javascript:void(0)">Home</a></li>
        </ol>
    </div>
</div>
<!-- row -->
<script src="/assets/js/components.js"></script>
<div class="container-fluid">
    <div class="row">
        <?php
            $mds = scandir(__DIR__."/../../modules");
            foreach ($mds as $mdd) {
                if($mdd != "." && $mdd != ".."){
                    $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
                    $mddash = __DIR__."/../../modules/".$mdd."/dashboard.php";
                    if(file_exists($mddash)){
                        include $mdconf;
                        include $mddash;
                    }
                }
            }
        ?>
    </div>
</div>
<!-- #/ container -->
<script type="text/javascript">
    
</script>
<script type="text/javascript">
    window.addEventListener("load",function(){
        
        // window.location.assign("/");
        

    });
    window.addEventListener("menucreated",function(){
        
        
    });
</script>
