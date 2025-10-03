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
                        <?php
                            echo $form->field($model, 'user_id', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入用户ID','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                        ?>
                        <?php
                            echo $form->field($model, 'nick_name', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入昵称','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                        ?>
                        <?php
                            echo $form->field($model, 'mobile', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入手机号','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                        ?>
                        <?php
                            echo $form->field($model, 'email', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入邮箱','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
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
