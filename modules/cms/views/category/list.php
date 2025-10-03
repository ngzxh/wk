<?php
use yii\widgets\ActiveForm;
use app\modules\cms\models\Category;
use app\models\ContentModel;
?>
<?php $this->beginContent('@app/modules/admin/views/layouts/_datatable_start.php'); ?><?php $this->endContent(); ?>
<div class="row">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <!-- 搜索表单 -->
                <div class="searchbox"  >
                    <?php $form = ActiveForm::begin(['options' => ['id'=>'searchform','class' => 'row gy-2 gx-3 align-items-center'], 'enableClientValidation' => false]); ?>
                    <?php
                    echo $form->field($model, 'cat_name', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-control','placeholder'=>'请输入栏目名称','autocomplete'=>'off'],'labelOptions' => ['class' => 'visually-hidden']]);
                    ?>

                    <?php
                    if(empty($selectedContentModelId))
                    {
                        echo $form->field($model, 'cat_type', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'tagcommend-3'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList(Category::sysconfigOptions('cat_type'), ['prompt'=>'栏目类型']);
                        echo $form->field($model, 'content_model_id', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'tagcommend-3'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList(ContentModel::modelOptions(), ['prompt'=>'内容模型']);

                    }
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
