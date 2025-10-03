<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <?php
                echo $form->field($model, 'title', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'url', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div><div class="text-muted col-md-5 input-word-aux" >提示：应包含完整HTTP协议部分</div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'logo', ['template' => '{label}<div class="col-md-10 mrl0">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->widget('manks\FileInput', ['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5,'buttonDivClass'=>'','defaultImage'=>''],'imageBlockClass'=>'','fixStyle'=>'','helpTips'=>'']);;
            ?>
            <?php
                echo $form->field($model, 'is_image', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','friend_link.is_image').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->is_image?true:false,'type'=>'checkbox','value'=>1,'id'=>'is_image-1'],'labelOptions' => ['data-on-label' => '是','data-off-label' => '否','for'=>'is_image-1']])->label('');
            ?>
            <?php
                echo $form->field($model, 'disabled', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','friend_link.disabled').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->disabled?true:false,'type'=>'checkbox','value'=>1,'id'=>'disabled-1'],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭','for'=>'disabled-1']])->label('');
            ?>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>