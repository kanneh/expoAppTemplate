<?php if($currentUser->has("useradmin")): ?>
<li class="mega-menu mega-menu-sm">
    <a class="has-arrow" href="javascript:void()" aria-expanded="false">
        <i class="fa fa-microchip menu-icon"></i><span class="nav-text">Core</span>
    </a>
    <ul aria-expanded="false">
        <?php if($currentUser->has("useradmin")): ?>
            <li><a href="<?php echo BASEURL ?>/core/account/">Users</a></li>
        <?php endif ?>
        <?php if($currentUser->has("useradmin")): ?>
            <li><a href="<?php echo BASEURL ?>/core/account/?me=api">Api Users</a></li>
        <?php endif ?>
        <!-- <li><a href="/app/sales/new/">System Configuration</a></li> -->
        <!-- <li><a href="/app/sales/">Install New Module</a></li> -->
    </ul>
</li>
<?php endif ?>