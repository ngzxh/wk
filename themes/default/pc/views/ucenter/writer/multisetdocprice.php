<?php
use yii\widgets\ActiveForm;
?>
<div class="ajaxform">
    <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
    <div class="mb-3 row  field-docreal-coin_price">
        <label class="col-md-2 col-form-label"><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>价格</label>
        <div class="col-md-10">
            <input type="text" id="coin_price" class="form-control " name="coin_price" value="" placeholder="" autocomplete="off">
        </div>
    </div>
<?php ActiveForm::end(); ?>
</div>