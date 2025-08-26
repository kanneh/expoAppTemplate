<?php 
$error=""; 
try {
    require __DIR__.'/../../../api/functions.php';
    $res = getASYCUDAAssesmentInfo($_POST['assser'],$_POST['assoffice'],$_POST['assnbr'],$_POST['assyr'],$currentUser->username);
    $_SESSION['ASS'] = json_encode($res);
    header("Location: ".getModuleUrl("paymentoptions.php",__DIR__."/"));
    $error = $id;
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<div class="offset-md-2 col-md-8 mt-4">
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>

    <form method="post" action="" class="text-right">
        <input type="hidden" name="assser" value="<?php echo $_POST['assser'] ?>" />
        <input type="hidden" name="assoffice" value="<?php echo $_POST['assoffice'] ?>" />
        <input type="hidden" name="assnbr" value="<?php echo $_POST['assnbr'] ?>" />
        <input type="hidden" name="assyr" value="<?php echo $_POST['assyr'] ?>" />
        <button class="btn btn-primary">Try again</button>
    </form>
</div>