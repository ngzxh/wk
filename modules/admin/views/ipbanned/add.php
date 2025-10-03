<?php
use yii\widgets\ActiveForm;
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<script src="<?php echo $assetsUrl;?>/libs/datepicker/datepicker.js"></script>
<script src="<?php echo $assetsUrl;?>/libs/datepicker/i18n/datepicker.zh-CN.js"></script>
<link  href="<?php echo $assetsUrl;?>/libs/datepicker/datepicker.css" rel="stylesheet">
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <?php
                echo $form->field($model, 'ip', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'expires', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('#ipbanned-expires').datepicker({
            format: 'yyyy-mm-dd',
            autoHide:true,
            zIndex:10000,
            language: 'zh-CN'
        });
    })
</script>