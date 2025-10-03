<?php
use yii\widgets\ActiveForm;
?>
<div class="row" style="min-height: 250px;">
    <div class="col-12">
        <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
        <div class="mb-3 row">
            <label class="col-md-2 col-form-label">栏目</label>
            <div class="col-md-5">
                <?php echo $catStr;?>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>