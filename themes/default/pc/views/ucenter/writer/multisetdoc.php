<?php
use yii\widgets\ActiveForm;
$setOptions = ['is_vip'=>'VIP专享','vip_free'=>'VIP免费','is_original'=>'原创','is_free'=>'免费']
?>
<style>
.optionsbox .dropdown.dselect-wrapper{height:45px;}
.optionsbox .dropdown.dselect-wrapper button{text-align:left;}
.ajaxform{min-height:200px;}
</style>
<div class="ajaxform" >
<?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">设置项</label>
    <div class="col-md-5 optionsbox" >
        <select class="form-select" data-dselect-clearable="true" name="fieldname" >
            <option value="">请选择</option>
            <?php if(is_array($setOptions))foreach($setOptions as $k=>$v){?>
                <option value="<?php echo $k;?>" ><?php echo $v;?></option>
            <?php }?>
        </select>
    </div>
</div>
<div class="mb-3 row">
    <label  class="col-md-2 col-form-label">状态</label>
    <div class="col-sm-auto">
        <input  value="1"  id="switch-open" type="checkbox" switch="success" class="row-switch" name="open">
        <label class="switch-check-label mt10" for="switch-open" data-on-label="开启" data-off-label="关闭"></label>
    </div>
</div>
<?php ActiveForm::end(); ?>
</div>