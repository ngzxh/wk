<?php
use yii\widgets\ActiveForm;
use app\assets\CoreAsset;
use app\assets\PluginsAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<link href="<?php echo $assetsUrl;?>/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<script src="<?php echo $assetsUrl;?>/libs/select2/js/select2.min.js"></script>
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <?php
                echo $form->field($model, 'nick_name', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'user_pwd', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div><div class="text-muted col-md-5 input-word-aux" ></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>

            <?php
                echo $form->field($model, 'mobile', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'email', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>

<script>
    //用于演示select2 在modal 中的使用，需要指定modal 层
    $(document).ready(function() {
       /* $('#school_id').select2({
            dropdownParent:$("#mymodal")
        });*/
    });
</script>