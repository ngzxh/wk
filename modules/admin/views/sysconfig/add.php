<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <?php
                echo $form->field($model, 'name', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','lay-verify'=>'required','lay-verType'=>'tips','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'bak', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-control layui-input','lay-verify'=>'required','lay-verType'=>'tips','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>

            <?php
                echo $form->field($model, 'type', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','lay-verify'=>'required','lay-verType'=>'tips','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList($model->typeOptions(), ['prompt'=>'请选择']);
            ?>
            <?php
                echo $form->field($model, 'is_form', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','sysconfig.is_form').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->is_form?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '是','data-off-label' => '否']])->label('');
            ?>
            <?php
                echo $form->field($model, 'is_system', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','resource.is_system').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->is_system?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
            ?>
            <?php
                echo $form->field($model, 'disabled', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','resource.disabled').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->disabled?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
            ?>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>