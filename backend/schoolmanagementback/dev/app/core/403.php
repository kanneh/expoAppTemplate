<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">

<?php
include "dashboard/head.php";
?>
<body>
    <?php include "dashboard/prepage.php"; ?>
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">
    <?php include "dashboard/header.php"; ?>
    <!--**********************************
        Content body start
    ***********************************-->
    <div class="content-body">
        <div class="offset-md-3 col-md-6 pt-5 text-center">
            <div class="d-inline-block h1 p-5 border" style="border-color: red !important;">403</div>
            <div class="d-inline-block h4">You do not have the required access right</div>
        </div>
    </div>
    <!--**********************************
        Content body end
    ***********************************-->
    <?php include "dashboard/footer.php"; ?>
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->
    <?php include "dashboard/afterpage.php"; ?>
</body>
</html>
<?php ob_end_flush(); ?>