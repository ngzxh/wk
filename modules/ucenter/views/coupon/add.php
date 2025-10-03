<?php
use yii\widgets\ActiveForm;

?>
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
            <div class="mb-3 row required">
                <label class="col-md-2 col-form-label">数量</label>
                <div class="col-md-10">
                    <input type="text" id="num" class="form-control layui-input" name="num" placeholder="" autocomplete="off" aria-required="true">
                    <div class="help-block"></div>
                </div>
            </div>
            <?php
            echo $form->field($model, 'payed_money', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>

            <?php
                echo $form->field($model, 'vip_type', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList($model->viptypeOptions(), ['prompt'=>'请选择']);
            ?>
            <?php
                echo $form->field($model, 'platform', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList($model->sysconfigOptions('coupon_platform'), ['prompt'=>'请选择']);
            ?>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
