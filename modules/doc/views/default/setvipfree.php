<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
        <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
        <?php
            echo $form->field($model, 'vip_free', ['template' => '<label class="col-md-2 col-form-label">'.$model->getAttributeName('vip_free').'</label><div class="col-md-10">{input}{label}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->vip_free?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
        ?>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>