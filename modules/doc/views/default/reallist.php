<?php
use yii\widgets\ActiveForm;
/*弹框中使用上传，需要把上传组件的资源优先注册*/
use manks\FileInputAsset ;
$asset = FileInputAsset::register($this);
?>
<?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_start.php'); ?><?php $this->endContent(); ?>
<div class="row ">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <!-- 搜索表单 -->
                <div class="searchbox"  >
                        <?php $form = ActiveForm::begin(['options' => ['id'=>'searchform','class' => 'row gy-2 gx-3 align-items-center'], 'enableClientValidation' => false]); ?>

                        <div class="col-sm-auto">
                            <?php echo $catStr;?>
                        </div>
                        <?php
                            echo $form->field($model, 'doc_type', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->typeOptions(), ['prompt'=>'文档类型']);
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
                            echo $form->field($model, 'is_original', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'is_original_1'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'原创']);
                        ?>
                        <?php
                            echo $form->field($model, 'is_recommend', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'is_recommend_1'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'推荐']);
                        ?>
                        <?php
                            echo $form->field($model, 'is_template', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'模板文件']);
                        ?>
                        <?php
                            echo $form->field($model, 'is_elected', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'精品']);
                        ?>
                        <?php
                            echo $form->field($model, 'is_free', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'免费']);
                        ?>
                        <?php
                            echo $form->field($model, 'view_ad', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'view_ad_1'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'广告奖励']);
                        ?>
                        <?php
                            echo $form->field($model, 'is_print', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->boolOptions(), ['prompt'=>'允许打印']);
                        ?>
                        <?php
                            echo $form->field($model, 'id', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入文档ID','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                        ?>
                        <?php
                            echo $form->field($model, 'title', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入文档标题','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                        ?>
                        <?php
                            echo $form->field($model, 'user_id', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入用户ID','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                        ?>
                        <?php
                            echo $form->field($model, 'user_name', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入用户名','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                        ?>


                        <div class="col-sm-auto">
                            <button type="button" class="btn btn-light" id="searchform-btn"><i class="fas fa-search"></i></button>
                        </div>
                    <?php ActiveForm::end(); ?>
                </div>
                <?php $this->beginContent('@app/modules/admin/views/layouts/_table.php'); ?><?php $this->endContent(); ?>
            </div>
        </div>
    </div>
</div>
<?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_end.php'); ?><?php $this->endContent(); ?>
<?php $this->beginContent('@app/modules/admin/views/layouts/_tablejs.php'); ?><?php $this->endContent(); ?>
