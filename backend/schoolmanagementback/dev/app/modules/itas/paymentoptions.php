<?php $error = $_SESSION['error']??""; ?>
<div class="offset-md-2 col-md-8">
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
        <div class="h2">Payment Platform Options</div>
        <p>Please choose the payment platform you prefer.</p>
    <form method="post" action="<?php echo getModuleUrl('braintree/index.php',dirname(__FILE__)."/") ?>" class="text-right mb-2">
        <button class="btn btn-primary w-100">Paypal Braintree</button>
    </form>
    <form method="post" action="<?php echo getModuleUrl('testbank/index.php',dirname(__FILE__)."/") ?>" class="text-right">
        <button class="btn btn-primary w-100">Test Bank</button>
    </form>
</div>