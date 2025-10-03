<?php
use yii\widgets\ActiveForm;
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>

<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <?php
                echo $form->field($model, 'user_name', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off','readonly'=>1],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'user_pwd', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'留空则不修改密码','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->passwordInput();
            ?>
            <?php
                echo $form->field($model, 'real_name', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'role_id', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList($model->roleOptions(), ['prompt'=>'请选择']);
            ?>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
