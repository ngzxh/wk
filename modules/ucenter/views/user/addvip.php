<?php
use yii\widgets\ActiveForm;

?>
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <?php
                echo $form->field($model, 'user_id', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'用户ID','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>

            <?php
                echo $form->field($model, 'vip_type', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList($model->userVipTypeOptions(), ['prompt'=>'请选择']);
            ?>
            <?php
                echo $form->field($model, 'expire_time', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div><div class="text-muted  input-word-aux"><strong class="text-dark">提示:</strong>留空则采用预设时长</div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off','type'=>'datetime-local'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>


        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
