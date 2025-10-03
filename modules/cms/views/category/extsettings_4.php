<?php
use yii\widgets\ActiveForm;
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
$linkMenuList = \app\common\models\EActiveRecord::linkmenuOptions();
?>
<?php ?>
<div class="row">
    <div class="col-12">
       <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'repeater layui-form form-horizontal'], 'enableClientValidation' => true]); ?>
        <?php
        echo $form->field($model, 'value', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','lay-verify'=>'required','lay-verType'=>'tips','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList($linkMenuList, ['prompt'=>'请选择']);
        ?>

        <?php
            echo $form->field($model, 'level', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row '],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
        ?>


        <div class="mb-3 row" hidden="">
            <button class="btn btn-primary waves-effect waves-light" lay-filter="modal-form-submit" id="modal-form-submit" lay-submit="" >提交</button>
        </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
