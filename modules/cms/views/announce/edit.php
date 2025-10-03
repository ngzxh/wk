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
                echo $form->field($model, 'start_time', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off','type'=>'datetime-local','value'=>str_replace(' ','T',get_date($model->start_time,'Y-m-d H:i:s'))],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>

            <?php
                echo $form->field($model, 'end_time', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off','type'=>'datetime-local','value'=>str_replace(' ','T',get_date($model->end_time,'Y-m-d H:i:s'))],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'hits', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <div class="mb-3 row required">
                <label  class="col-md-2 col-form-label">内容</label>
                <div class="col-md-10">
                    <?php echo app\common\widget\UeditorWidget::widget(array('id'=>'announce-content','name'=>'Announce[content]','toolBar'=>'basic','defaultValue'=>$model->content,'height'=>'200','width'=>'100%'));?>
                </div>
            </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>