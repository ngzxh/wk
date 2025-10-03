<?php
use yii\widgets\ActiveForm;
?>
<div class="ajaxform">
<?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'layui-form form-horizontal'], 'enableClientValidation' => false,'action'=>API_URL.'shop/createaddress']); ?>
<?php
    echo $form->field($model, 'name', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','lay-verify'=>'required|real_name','lay-verType'=>'tips','placeholder'=>'请输入收货人姓名','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->label('收货人');
?>
<?php
    echo $form->field($model, 'mobile', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','lay-verify'=>'required|mobile','lay-verType'=>'tips','placeholder'=>'请输入收货人手机号','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->label('手机号码');
?>
<div class="mb-3 row">
    <label class="col-md-2 col-form-label" >所在地区</label>
    <?php echo  \app\common\widget\LinkmenuWidget::widget(['key_id'=>1,'name'=>'region_id','id'=>'region_id_1','level'=>3,'model'=>$model,'emptyTxts'=>['省份','城市','区县'],'value'=>$model->region_id,'selectClass'=>'form-select original ','blockClass'=>'col-md-10 row','unitClass'=>'col-md-4','unitStyle'=>'padding-right:10px;','required'=>'required']);?>
</div>
<?php
    echo $form->field($model, 'address', ['template' => '{label}<div class="col-md-10">{input}</div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','lay-verify'=>'required','lay-verType'=>'tips','placeholder'=>'街道、楼牌号等','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']])->label('详细地址');
?>
<?php
    echo $form->field($model, 'is_default', ['template' => '<label class="col-md-2 col-form-label">'.Yii::t('attr','shopping_address.is_default').'</label><div class="col-md-10">{input}{label}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['switch' => 'success','checked'=>$model->is_default?true:false,'type'=>'checkbox','value'=>1,'id'=>'is_default-1'],'labelOptions' => ['data-on-label' => '是','data-off-label' => '否','for'=>'is_default-1']])->label('');
?>
<input name="id" value="<?php echo $model->address_id;?>"  type="hidden">
<div class="mb-3 row" hidden="">
    <button class="btn btn-primary waves-effect waves-light" lay-filter="modal-form-submit" id="modal-form-submit" lay-submit="" >提交</button>
</div>
<?php ActiveForm::end(); ?>
</div>
<script>
$(document).ready(function(){
    var layer = layui.layer
        ,form = layui.form;
    form.verify({
        real_name:[/^[\u4E00-\u9FA5]{2,4}$/,'只能输入汉字2-4个']
    });
})
</script>
<?php
//$form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true,'action'=>API_URL.'shop/editaddress']); ?>
<?php
// echo $form->field($model, 'name', ['template' => '{label}<div class="col-md-10">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3 row'],'inputOptions' =>['class' => 'form-control layui-input','placeholder'=>'账号由5-16位字符组成','autocomplete'=>'off'],'labelOptions' => ['class' => 'col-md-2 col-form-label']]);
?>