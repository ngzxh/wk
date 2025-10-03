<?php
use yii\widgets\ActiveForm;
use app\assets\CoreAsset;
$asset = CoreAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="row">
    <div class="col-12">
       <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'repeater layui-form form-horizontal'], 'enableClientValidation' => true]); ?>
        <div>
            <div data-repeater-item class="row mb-4">
                <div class="col-sm-12">
                    <input  type="text" name="value"  value="<?php echo $args;?>" class="form-control"  autocomplete="off">
                    <div class="text-muted input-word-aux">提示：填写系统参数标识符</div>
                </div>
            </div>
        </div>
        <div class="mb-3 row" hidden="">
            <button class="btn btn-primary waves-effect waves-light" lay-filter="modal-form-submit" id="modal-form-submit" lay-submit="" >提交</button>
        </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>
