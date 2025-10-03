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
                    <h4 class="card-title">管理<?php echo Yii::$app->controller->module->docconfig['docname']; ?></h4>
                    <!-- 搜索表单 -->
                    <div class="searchbox">
                        <?php $form = ActiveForm::begin(['options' => ['id'=>'tsearchform','class' => 'row gy-2 gx-3','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                        <div class="col-sm-auto">
                            <?php echo $catStr;?>
                        </div>
                        <?php
                        echo $form->field($model, 'doc_type', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->typeOptions(), ['prompt'=>'类型']);
                        ?>
                        <?php
                        echo $form->field($model, 'is_vip', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'is_vip_1'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'VIP专享']);
                        ?>
                        <?php
                        echo $form->field($model, 'vip_free', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'vip_free_1'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'VIP免费']);
                        ?>
                        <?php
                            echo $form->field($model, 'is_new', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'is_new_1'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'最新']);
                        ?>
                        <?php
                            echo $form->field($model, 'is_hot', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'is_hot_1'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'热门']);
                        ?>
                        <?php
                            echo $form->field($model, 'status', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->statusOptions(), ['prompt'=>'审核状态']);
                        ?>
                        <?php
                            echo $form->field($model, 'title', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入标题','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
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