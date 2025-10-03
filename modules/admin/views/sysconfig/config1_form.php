<?php
use yii\widgets\ActiveForm;
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="row">
    <div class="col-12">
            <blockquote class="blockquote font-size-14 mb-4">
                <p>标签一栏可以对配置项添加提示，格式："发帖数量限制|提示：0为不限制"，竖线前面为标签，后面为提示信息</p>
            </blockquote>
            <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'repeater layui-form form-horizontal'], 'enableClientValidation' => true]); ?>
        <div data-repeater-list="group-a">
            <?php if(!empty($args))foreach($args as $k=>$v){?>
            <div data-repeater-item class="row mb-4">
                <label  class="col-sm-1 col-form-label">值</label>
                <div class="col-sm-2">
                    <input  type="text" name="k" value="<?php echo $k;?>" lay-verify="required"  lay-verType="tips" class="form-control"  autocomplete="off">
                </div>
                <label  class="col-sm-1 col-form-label">标签</label>
                <div class="col-sm-3">
                    <input type="text"  name="v"  value="<?php echo is_array($v)?$v[0]:$v;?>" lay-verify="required" lay-verType="tips"  class="form-control" autocomplete="off" >
                </div>
                <label  class="col-sm-1 col-form-label">类型</label>
                <div class="col-sm-3">
                    <?php echo \app\common\components\FormElements::select(\app\modules\admin\models\Sysconfig::formtypeOptions(),$v[1],Yii::t('admin','please select'),"name='f'  data-dselect-clearable='true' class='form-select '");?>
                </div>
                <div class="col-lg-1 align-self-center">
                    <div class="d-grid">
                        <input data-repeater-delete type="button" class="btn btn-primary" value="删除"/>
                    </div>
                </div>
            </div>
            <?php }else{?>
            <div data-repeater-item class="row mb-4">
                <label  class="col-sm-1 col-form-label">值</label>
                <div class="col-sm-2">
                    <input  type="text" name="k" lay-verify="required"  lay-verType="tips" class="form-control"  autocomplete="off">
                </div>
                <label  class="col-sm-1 col-form-label">标签</label>
                <div class="col-sm-3">
                    <input type="text" name="v" lay-verify="required" lay-verType="tips"  class="form-control" autocomplete="off" >
                </div>
                <label  class="col-sm-1 col-form-label">类型</label>
                <div class="col-sm-3">
                   <?php echo \app\common\components\FormElements::select(\app\modules\admin\models\Sysconfig::formtypeOptions(),0,Yii::t('admin','please select'),"name='f'  data-dselect-clearable='true' class='form-select '");?>
                </div>
                <div class="col-lg-1 align-self-center">
                    <div class="d-grid">
                        <input data-repeater-delete type="button" class="btn btn-primary" value="删除"/>
                    </div>
                </div>
            </div>
            <?php }?>
        </div>
        <input data-repeater-create type="button" class="btn btn-success mt-3 mt-lg-0" value="新增"/>
        <div class="mb-3 row" hidden="">
            <button class="btn btn-primary waves-effect waves-light" lay-filter="modal-form-submit" id="modal-form-submit" lay-submit="" >提交</button>
        </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
<script src="<?php echo $assetsUrl;?>/libs/jquery.repeater/jquery.repeater.min.js"></script>
<script>
$(document).ready(function() {
    $(".repeater").repeater({
        show: function() {
            $(this).slideDown()
        },
        hide: function(e) {
            $(this).slideUp(e)
        },
        ready: function(e) {}
    })
});
</script>