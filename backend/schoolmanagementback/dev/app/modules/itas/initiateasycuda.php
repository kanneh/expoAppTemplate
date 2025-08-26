<?php $error=""; ?>
<div class="offset-md-2 col-md-8 mt-5">
    <div class="h3 border-bottom text-center mb-2">ASYCUDA Payment</div>
    <?php if($error): ?>
        <div class="alert alert-danger alert-dimissible"><?php echo $error; ?></div>
    <?php endif ?>
    <form method="post" action="<?php echo getModuleUrl('getasycudaassementinfo.php',dirname(__FILE__)."/") ?>">
        <div class="mb-2">
            <label>Assement Office Code</label>
            <input type="text" value="" name="ast_office" class="form-control"/>
        </div>
        <div class="mb-2">
            <label>Assement Year</label>
            <input type="number" value="" name="ast_ayr" class="form-control"/>
        </div>
        <div class="mb-2">
            <label>Assement Serial</label>
            <input type="text" value="" name="ast_ser" class="form-control"/>
        </div>
        <div class="mb-2">
            <label>Assement Number</label>
            <input type="text" value="" name="ast_nbr" class="form-control"/>
        </div>
        <div class="mb-2">
            <input type="submit" value="Verify" class="btn btn-primary"/>
        </div>
    </form>
</div>
