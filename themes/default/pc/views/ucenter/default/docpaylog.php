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
                    <h4 class="card-title">我的下载</h4>
                    <!-- 搜索表单 -->
                    <div class="searchbox"  >
                        <?php $form = ActiveForm::begin(['options' => ['id'=>'tsearchform','class' => 'row gy-2 gx-3 align-items-center','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                        <?php
                            echo $form->field($model, 'title', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入关键词','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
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