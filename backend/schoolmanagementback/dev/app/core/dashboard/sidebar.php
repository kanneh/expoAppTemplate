<!--**********************************
    Sidebar start
***********************************-->
<div class="nk-sidebar">           
    <div class="nk-nav-scroll">
        <ul class="metismenu" id="menu">
            <li class="nav-label">Dashboard</li>
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="icon-speedometer menu-icon"></i><span class="nav-text">Dashboard</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="<?php echo getCoreUrl('dashboard/') ?>">Home</a></li>
                </ul>
            </li>
            <?php include __DIR__."/../menu.php"; ?>
            <?php
                $mds = scandir(__DIR__."/../../modules");
                foreach ($mds as $mdd) {
                    if($mdd != "." && $mdd != ".."){
                        $mdconf = __DIR__."/../../modules/".$mdd."/config.php";
                        $mddash = __DIR__."/../../modules/".$mdd."/menue.php";
                        if(file_exists($mddash)){
                            include $mdconf;
                            include $mddash;
                        }
                    }
                }
            ?>
        </ul>
    </div>
    <script type="text/javascript" src="/assets/js/menu.js"></script>
</div>
<!--**********************************
    Sidebar end
***********************************-->