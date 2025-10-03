<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <?php
                    if(is_array($settings))foreach($settings as $k=>$labelInfo){
                        $label = explode("|",$labelInfo);
                ?>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label"><?php echo $label[0];?></label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="point[<?php echo $k;?>]" autocomplete="off" value="<?php echo $config[$k];?>" >
                    </div>
                    <?php if(!empty($label[1])){?>
                    <div class="text-muted col-md-5 input-word-aux" >提示：<?php echo $label[1];?></div>
                    <?php }?>
                </div>
                <?php }?>
                <div class="row justify-content-end">
                    <div class="col-md-10">
                        <div>
                            <button type="submit" class="btn btn-primary w-md">提交</button>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
            <!-- end card body -->
        </div>
    </div>
</div>

