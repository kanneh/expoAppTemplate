<?php $error=""; ?>
<div class="offset-md-2 col-md-8 mt-5">
    <div class="h3 border-bottom text-center mb-2">ITAS Payment</div>
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
    <form method="post">
        <div class="mb-2">
            <label>TIN</label>
            <input type="text" value="" name="tin" class="form-control"/>
        </div>
        <div class="mb-2">
            <label>PRN</label>
            <input type="text" value="" name="prn" class="form-control"/>
        </div>
        <div class="mb-2">
            <input type="submit" value="Verify" class="btn btn-primary"/>
        </div>
    </form>
</div>
