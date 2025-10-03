<?php
use yii\widgets\ActiveForm;
$setOptions = [
        'is_new'=>'最新',
        'is_hot'=>'热门',
        'is_recommend'=>'推荐',
        'is_elected'=>'精品',
        'is_original'=>'原创',
        'is_free'=>'免费',
        'is_vip'=>'VIP专享',
        'vip_free'=>'VIP免费',
        'set_coin_price'=>Yii::$app->params['coin']['coin_name'].'价格',
        'is_template'=>'模板文件',
        'is_print'=>'允许打印'
]
?>
<div class="row">
    <div class="col-12" style="min-height: 250px;">
        <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
        <div class="mb-3 row">
            <label  class="col-md-3 col-form-label">设置项</label>
            <div class="col-md-5">
                <select class="form-select" data-dselect-clearable="true" name="fieldname" id="fieldname">
                    <option value="">请选择</option>
                    <?php if(is_array($setOptions))foreach($setOptions as $k=>$v){?>
                        <option value="<?php echo $k;?>" ><?php echo $v;?></option>
                    <?php }?>
                </select>
            </div>
        </div>



        <div class="mb-3 row" id="price_box" style="display:none;">
            <label  class="col-md-3 col-form-label"><?php echo Yii::$app->params['coin']['coin_name'].'价格';?></label>
            <div class="col-md-5">
                <input type="text" class="form-control" name="coin_price" autocomplete="off" value="">
            </div>
        </div>

        <div class="mb-3 row">
            <label  class="col-md-3 col-form-label">全部资源</label>
            <div class="col-sm-auto">
                <input name="all"  value="1"  type="checkbox" id="switch-all"  switch="success" class="row-switch"  >
                <label class="switch-check-label mt10" for="switch-all" data-on-label="选择" data-off-label="选择"></label>
            </div>
            <div class="text-muted col-sm-auto input-word-aux" >提示：开启后会对全平台资源进行批量设置（不用勾选资源）</div>
        </div>
        <div class="mb-3 row" id="status_box" >
            <label  class="col-md-3 col-form-label">状态</label>
            <div class="col-sm-auto">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="open" value="1"><label class="form-check-label" for="formCheck1">开启</label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="open" value="-1"><label class="form-check-label" for="formCheck1">关闭</label>
                </div>
               <!-- <input  value="1"  id="switch-open" type="checkbox" switch="success" class="row-switch" name="open">
                <label class="switch-check-label mt10" for="switch-open" data-on-label="开启" data-off-label="关闭"></label>-->
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
<script>
$('#fieldname').change(function(){

    if($(this).val()=='set_coin_price')
    {
        $('#price_box').show();
        $('#status_box').hide();
    }
    else
    {
        $('#price_box').hide();
        $('#status_box').show();
    }
})
</script>