<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">

<?php
include "head.php";
?>
<body>
    <?php include "prepage.php"; ?>
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">
    <?php include "header.php"; ?>
    <!--**********************************
        Content body start
    ***********************************-->
    <div class="content-body">
        <?php include $content; ?>
    </div>
    <!--**********************************
        Content body end
    ***********************************-->
    <?php include "footer.php"; ?>
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->
    <?php include "afterpage.php"; ?>
</body>
</html>
<?php ob_end_flush(); ?>