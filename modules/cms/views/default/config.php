<?php
use app\models\ContentModel;
use app\common\components\FormElements;
use yii\widgets\ActiveForm;
?>
<div class="row">
    <div class="col-12">
        <div class="card main-wrapper">
            <div class="card-body">
                <?php $form = ActiveForm::begin(['options' => ['class' => 'form-horizontal'], 'enableClientValidation' => true]); ?>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">资讯关联模型</label>
                    <div class="col-md-5">
                           <?php echo FormElements::select(ContentModel::modelOptions(),$config['news_model_id'],'请选择','class=\'form-select\'  data-dselect-clearable=\'true\' name=\'cms[news_model_id]\'');?>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">资讯面包屑名称</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="cms[news_breadname]" autocomplete="off" value="<?php echo $config['news_breadname'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：开启后前台面包屑导航中显示该名称，留空则显示默认</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">资讯内容名称</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="cms[news_contentname]" autocomplete="off" value="<?php echo $config['news_contentname'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：开启后前台显示该名称，留空则显示默认</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">资讯默认列表页标题</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="cms[news_meta_title]" autocomplete="off" value="<?php echo $config['news_meta_title'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">资讯默认列表页关键词</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="cms[news_meta_keywords]" autocomplete="off" value="<?php echo $config['news_meta_keywords'];?>" >
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页,词语之间使用半角逗号','分隔</div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label  class="col-md-2 col-form-label">资讯默认列表页摘要</label>
                    <div class="col-md-5">
                        <div class="input-group">
                            <textarea class="form-control" name="cms[news_meta_description]"  autocomplete="off" style="height:70px"><?php echo $config['news_meta_description'];?></textarea>
                        </div>
                        <div class="text-muted col-sm-auto input-word-aux" >提示：用于设置未选择栏目时候的列表页</div>
                    </div>
                </div>

                <div class="row justify-content-end">
                    <div class="col-md-10">
                        <div>
                            <button type="submit" class="btn btn-primary w-md">提交</button>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
            <!-- end card body -->
        </div>
    </div>
</div>

