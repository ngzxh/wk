<?php
use yii\widgets\ActiveForm;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>

<div class="main-con w1060">
    <div class="row fenxiao">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">最新上传</h4>
                    <!-- 搜索表单 -->
                    <div class="searchbox">
                        <?php $form = ActiveForm::begin(['options' => ['id'=>'tsearchform','class' => 'row gy-2 gx-3 align-items-center','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                        <div class="col-sm-auto">
                            <?php echo $catStr;?>
                        </div>
                        <?php
                        echo $form->field($model, 'doc_type', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->typeOptions(), ['prompt'=>'类型']);
                        ?>
                        <?php
                        echo $form->field($model, 'trans_status', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->transOptions(), ['prompt'=>'转码状态']);
                        ?>
                        <?php
                        echo $form->field($model, 'status', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->statusOptions(), ['prompt'=>'审核状态']);
                        ?>
                        <div class="col-sm-auto">
                            <button type="button" class="btn btn-light" id="tsearchform-btn"><i class="fas fa-search"></i></button>
                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_start.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_end.php'); ?><?php $this->endContent(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctablejs.php'); ?><?php $this->endContent(); ?>