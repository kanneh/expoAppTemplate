<?php if($currentUser->has("financeadmin")): ?>
    <li class="mega-menu">
        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
            <i class="fa fa-money menu-icon"></i><span class="nav-text">Finance</span>
        </a>
        <ul aria-expanded="false">
            <li><a href="<?php echo getModuleUrl('index.php'); ?>">Dashboard</a></li>
            <li><a href="<?php echo getModuleUrl('accounts/'); ?>">Accounts</a></li>
            <li><a href="<?php echo getModuleUrl('initiateasycuda.php'); ?>">Pay ASYCUDA</a></li>
            <!--<li><a href="<?php echo getModuleUrl('vehicles.php'); ?>">Vehicles</a></li>
            <li><a href="<?php echo getModuleUrl('insuranceclasses.php'); ?>">Insurance Classes</a></li> -->
        </ul>
    </li>
<?php endif ?>