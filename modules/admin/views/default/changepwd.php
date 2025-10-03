<?php
use yii\widgets\ActiveForm;
?>
<div class="card main-wrapper">
    <div class="card-body">
        <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
                <div class="row">
                    <div class="col-12">
                        <?php
                            echo $form->field($model, 'original_pwd', ['template' => '{label}{input}<div class="help-block"></div>','options' =>['class' => 'mb-3'],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off','value'=>''],'labelOptions' => ['class' => 'form-label']])->passwordInput();
                        ?>
                        <?php
                            echo $form->field($model, 'new_pwd', ['template' => '{label}<p class="text-muted mb-2">
                                                提示：由6-12位字母数字下划线及<mark title="!@#$%^&*" >特殊字符</mark>组成
                                            </p><div class="col-md-12">{input}</div><div class="help-block"></div>','options' =>['class' => 'mb-3'],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off','value'=>''],'labelOptions' => ['class' => 'form-label']])->passwordInput();
                        ?>
                        <?php
                            echo $form->field($model, 'retype_pwd', ['template' => '{label}{input}<div class="help-block"></div>','options' =>['class' => 'mb-3'],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off','value'=>''],'labelOptions' => ['class' => 'form-label']])->passwordInput();
                        ?>
                        <div class="row justify-content-end">
                            <div class="col-md-12">
                                <div>
                                    <button type="submit" class="btn btn-primary w-md" >提交</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
         <?php ActiveForm::end(); ?>
    </div>
    <!-- end card body -->
</div>
