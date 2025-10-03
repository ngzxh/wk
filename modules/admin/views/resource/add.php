<?php
use yii\widgets\ActiveForm;
?>
<style>
/*.form-select.layui-form-danger+ .dselect-wrapper>button.form-select {border:1px solid #ff0000}*/
</style>
<div class="row">
    <div class="col-12">
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'layui-form form-horizontal'], 'enableClientValidation' => false]); ?>

            <?php
                echo $form->field($model, 'name', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','lay-verify'=>'required','lay-verType'=>'tips','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <div class="mb-3 row required">
                <label class="col-md-2 col-form-label" for="resource-name">中文名称</label>
                <div class="col-md-10"><input type="text" id="zh-name" class="form-control layui-input" name="zh-name" lay-verify="required" lay-vertype="tips"  autocomplete="off" aria-required="true" value="<?php echo Yii::t('resource',$model->name);?>"></div>
            </div>
            <?php
                echo $form->field($model, 'block', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','lay-verify'=>'required','lay-verType'=>'tips','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList(Yii::$app->controller->resourceBlock, ['prompt'=>'请选择']);
            ?>
            <div class="mb-3 row ">
                <label class="col-md-2 col-form-label" for="resource-name">父级</label>
                <div class="col-md-10"><?php echo $parentStr;?></div>
            </div>
            <?php
                echo $form->field($model, 'menu_type', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','lay-verify'=>'required','lay-verType'=>'tips','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->dropDownList($model->menutypeOptions(), ['prompt'=>'请选择']);
            ?>
            <?php
                echo $form->field($model, 'module', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'controller', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'action', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'data', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'url', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>

            <?php
                echo $form->field($model, 'show_function', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'例如：row.is_system!=1','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'icon_class', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','lay-verType'=>'tips','placeholder'=>'例如：bx bx-plus','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'btn_class', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','lay-verType'=>'tips','placeholder'=>'例如：primary','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'list_order', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row required'],'inputOptions' =>['class' => 'form-control layui-input','lay-verify'=>'required','lay-verType'=>'tips','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
            ?>
            <?php
                echo $form->field($model, 'pop_large', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','resource.pop_large').'</label><div class="col-md-10">{input}{label}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->pop_large?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
            ?>
            <?php
                echo $form->field($model, 'is_system', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','resource.is_system').'</label><div class="col-md-10">{input}{label}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->is_system?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
            ?>
            <?php
                echo $form->field($model, 'disabled', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','resource.disabled').'</label><div class="col-md-10">{input}{label}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->disabled?true:false,'type'=>'checkbox','value'=>1],'labelOptions' => ['data-on-label' => '开启','data-off-label' => '关闭']])->label('');
            ?>

            <div class="mb-3 row" hidden="">
                <button class="btn btn-primary waves-effect waves-light" lay-filter="modal-form-submit" id="modal-form-submit" lay-submit="" >提交</button>
            </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>