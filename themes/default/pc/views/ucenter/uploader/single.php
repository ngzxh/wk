<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form upload-doc-box layui-form-pane'], 'enableClientValidation' => false]); ?>
<div class="uplodo flexbetwen">
    <?php
        echo $form->field($modelData, 'file',['labelOptions' => ['class' => 'layui-form-label'],'options' => ['class' => '','style'=>'width:100%']])->label(false)->widget('manks\FileInput', ['clientOptions' => ['pick' => ['multiple' => false],'buttonTxt'=>'选择文件','uploadType'=>88,'formData'=>['coin_name'=>Yii::$app->params['coin']['coin_name'],'upload_limit_day'=>$upload_limit_day,'manageUrl'=>SiteUrl::myupload(),'init_limit_day'=>$init_limit_day,'folder'=>'doc'],'fileNumLimit'=>1]]);
   ?>
</div>

<div class="row" style="width:1220px;margin:0 auto;">
    <div class="col-md-12" id="maininfo">
        <?php
            echo $form->field($model, 'title', ['template' => '{label}<div class="layui-input-block">{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input','placeholder'=>'请填写'.Yii::$app->controller->module->docconfig['docname'].'标题'],'labelOptions' => ['class' => 'layui-form-label']]);
        ?>
        <div class="layui-form-item" >
            <label class="layui-form-label">栏目</label>
            <div>
                <?php echo  \app\common\widget\LinkcatWidget::widget(['content_model_id'=>Yii::$app->controller->module->docconfig['content_model_id'],'name'=>'cat_id','level'=>Yii::$app->controller->module->docconfig['catlevel'],'model'=>$model,'emptyTxts'=>['请选择','请选择','请选择'],'value'=>'','selectClass'=>'form-select original ','blockClass'=>'mb-3 row','unitClass'=>'col-md-'.(12/Yii::$app->controller->module->docconfig['catlevel']),'unitStyle'=>'padding-right:10px;']);?>
            </div>
        </div>
        <div id="ext_type_box" style="display:none"></div>
        <?php
            echo $form->field($model, 'coin_price', ['template' => '{label}<div class="layui-input-inline" style="width: 121;">{input}</div><div class="layui-form-mid frex"> <input type="checkbox" id="free" lay-skin="primary" lay-filter="free" title="免费" ></div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input','placeholder'=>'请填写售价'],'labelOptions' => ['class' => 'layui-form-label']])->label(Yii::$app->controller->module->coinconfig['coin_name'].'价格');
        ?>

        <?php
            echo $form->field($model, 'tags', ['template' => '{label}<div class="layui-input-block">{input} <span class="layui-btn layui-btn-xs layui-bg-blue" id="auto_get_tags" style="margin-top: 5px;">点击获标签</span></div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'','placeholder'=>'可填写多个,以英文逗号分隔'],'labelOptions' => ['class' => 'layui-form-label']]);
        ?>
    </div>
    <div class="col-md-4">
        <div id="thumbbox"  style="display:none">
        <?php
           echo $form->field($model, 'thumb', ['template' => '{label}<div class="mrl0" style="float:left;margin-left:30px;">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3'],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'form-label']])->widget('manks\FileInput', ['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5,'buttonDivClass'=>'','defaultImage'=>'','buttonTxt'=>'选择封面','fileSingleSizeLimit'=>1024*1024],'imageBlockClass'=>'','fixStyle'=>'margin-left:0 !important;margin-top:0 !important;','containStyle'=>'margin-left:0 !important','helpTips'=>'<ul><li>提示</li><li>1.要求图片简洁，主题与标题一致</li><li>2.支持JPG,PNG格式</li><li>3.图片尺寸（250px*360px）</li><li>4.文件不超过1MB</li></ul>'])->label('');
        ?>
        </div>
    </div>
</div>
<?php
echo $form->field($model, 'description', ['template' => '{label}<div class="layui-input-block">{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-textarea','placeholder'=>'请输入'.Yii::$app->controller->module->docconfig['docname'].'简介'],'labelOptions' => ['class' => 'layui-form-label']])->textarea(['style'=>'height:70px']);
?>
<div class="layui-form-item" id="editorbox"  style="display:none">
    <label class="layui-form-label inline-form-label " >详情</label>
    <div class="layui-input-block" >
        <div class="ueditor" style="margin:15px 0;">
            <?php echo app\common\widget\UeditorWidget::widget(array('id'=>'content','name'=>'DocData[content]','toolBar'=>'publish','defaultValue'=>$modelData->content,'height'=>'400','allowUploadAttachment'=>1));;?>
        </div>
    </div>
</div>

<div class="layui-form-item">
    <div class="layui-input-block">
        <span  id="agree_tips" >
          <input type="checkbox" id="agree" lay-skin="primary" title="同意" checked="checked" lay-filter="agree">
          <a class="aged" href="<?php echo SiteUrl::page(getSysconfigValue('uploaddoc_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->pubagreements->title;?>》</a>
        </span>
    </div>
</div>

<div class="layui-form-item">
    <button class="layui-btn" lay-submit lay-filter="up-single"> 发布<?php echo Yii::$app->controller->module->docconfig['docname'];?> </button>
</div>
<input name="Doc[md5]" id="doc-md5" type="hidden" value="<?php echo $model->md5;?>">
<input name="Doc[ext]" id="doc-ext" type="hidden" value="<?php echo $model->ext;?>">
<input name="Doc[filesize]" id="doc-filesize" type="hidden" value="<?php echo $model->filesize;?>">
<input id="real"  type="hidden" value="0">
<?php ActiveForm::end(); ?>
<!-- 上传部分结束 -->
<?php echo \app\modules\ucenter\widget\UploadtipWidget::widget(['fileTypeList'=>$fileTypeList,'init_limit_day'=>$init_limit_day,'upload_limit_day'=>$upload_limit_day]); ?>
<script>
    var max_price =  <?php echo $max_price;?>;
</script>
<script src="<?php echo $assetsUrl;?>/js/upload.js"></script>