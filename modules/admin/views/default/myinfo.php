<?php
use yii\widgets\ActiveForm;
?>
<div class="card main-wrapper">
    <div class="card-body">
        <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="row">
                    <div class="col-12">
                        <?php
                            echo $form->field($model, 'real_name', ['template' => '{label}{input}<div class="help-block"></div>','options' =>['class' => 'mb-3'],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'form-label']]);
                        ?>
                        <?php
                            echo $form->field($model, 'email', ['template' => '{label}{input}<div class="help-block"></div>','options' =>['class' => 'mb-3'],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'form-label']]);
                        ?>
                        <?php
                            echo $form->field($model, 'avatar', ['template' => '{label}<div class="mrl0">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3'],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'form-label']])->widget('manks\FileInput', ['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5,'buttonDivClass'=>'','defaultImage'=>''],'imageBlockClass'=>'','fixStyle'=>'','helpTips'=>'']);;
                        ?>
                        <div class="row justify-content-end">
                            <div class="col-md-12">
                                <div>
                                    <button type="submit" class="btn btn-primary w-md">提交</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
         <?php ActiveForm::end(); ?>
    </div>
    <!-- end card body -->
</div>
