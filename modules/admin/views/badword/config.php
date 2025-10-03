<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
         <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">开启PC站过滤</label>
            <div class="col-sm-auto">
                <input  value="1"  id="switch-open_pc" type="checkbox" switch="success" class="row-switch" name="open_pc" <?php if($config['open_pc']){?> checked <?php }?>>
                <label class="switch-check-label mt10" for="switch-open_pc" data-on-label="开启" data-off-label="关闭"></label>
            </div>
            <div class="text-muted col-sm-auto input-word-aux" >提示：开启后对PC站过滤</div>
        </div>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">开启手机站过滤</label>
            <div class="col-sm-auto">
                <input  value="1"  id="switch-open_wap" type="checkbox" switch="success" class="row-switch" name="open_wap" <?php if($config['open_wap']){ ?> checked <?php }?>>
                <label class="switch-check-label mt10" for="switch-open_wap" data-on-label="开启" data-off-label="关闭"></label>
            </div>
            <div class="text-muted col-sm-auto input-word-aux" >提示：开启后对手机站过滤</div>
        </div>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">开启爬虫过滤</label>
            <div class="col-sm-auto">
                <input  value="1"  id="switch-open_spider" type="checkbox" switch="success" class="row-switch" name="open_spider" <?php if($config['open_spider']){ ?> checked <?php }?>>
                <label class="switch-check-label mt10" for="switch-open_spider" data-on-label="开启" data-off-label="关闭"></label>
            </div>
            <div class="text-muted col-sm-auto input-word-aux" >提示：开启后对爬虫过滤</div>
        </div>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">过滤时段</label>
            <div class="col-md-10">
                <input type="text" class="form-control" name="hours" autocomplete="off" value="<?php echo $config['hours'];?>">
                <div class="text-muted  input-word-aux" >提示：过滤机制工作的时间段（24小时制），多个时段以“,”号分隔，留空则全天候有效</div>
            </div>
        </div>

        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">开启过滤</label>
            <div class="col-sm-auto">
                <input  value="1"  id="switch-open" type="checkbox" switch="success" class="row-switch" name="open" <?php if($config['open']){?> checked <?php }?>>
                <label class="switch-check-label mt10" for="switch-open" data-on-label="开启" data-off-label="关闭"></label>
            </div>
            <div class="text-muted col-sm-auto input-word-aux" >提示：开启敏感词过滤</div>
        </div>
        <?php ActiveForm::end(); ?>
    </div> <!-- end col -->
</div>