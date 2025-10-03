<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
        <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
        <?php
            echo $form->field($model, 'cat_name', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
        ?>
        <div class="mb-3 row ">
            <label class="col-md-2 col-form-label" for="resource-name">父级</label>
            <div class="col-md-10"><?php echo $parentStr;?></div>
        </div>
        <?php
        echo $form->field($model, 'url', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
        ?>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>