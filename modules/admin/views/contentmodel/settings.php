<?php
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
        <?php $form = ActiveForm::begin(['options' => ['id'=>'modal-form','class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">聚合页标题(PC)</label>
            <div class="col-md-10">
                <input type="text" class="form-control" name="settings[seo_title]" autocomplete="off" value="<?php echo $settings['seo_title'];?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">聚合页关键词(PC)</label>
            <div class="col-md-10">
                <input type="text" class="form-control" name="settings[seo_keywords]" autocomplete="off" value="<?php echo $settings['seo_keywords'];?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">聚合页描述(PC)</label>
            <div class="col-md-10">
                <textarea class="form-control" name="settings[seo_description]"  autocomplete="off" style="height:70px"><?php echo $settings['seo_description'];?></textarea>
            </div>
        </div>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">聚合页标题(WAP)</label>
            <div class="col-md-10">
                <input type="text" class="form-control" name="settings[seo_wap_title]" autocomplete="off" value="<?php echo $settings['seo_wap_title'];?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">聚合页关键词(WAP)</label>
            <div class="col-md-10">
                <input type="text" class="form-control" name="settings[seo_wap_keywords]" autocomplete="off" value="<?php echo $settings['seo_wap_keywords'];?>">
            </div>
        </div>
        <div class="mb-3 row">
            <label  class="col-md-2 col-form-label">聚合页描述(WAP)</label>
            <div class="col-md-10">
                <textarea class="form-control" name="settings[seo_wap_description]"  autocomplete="off" style="height:70px"><?php echo $settings['seo_wap_description'];?></textarea>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>