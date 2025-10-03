<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\PcAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form upload-doc-box layui-form-pane'], 'enableClientValidation' => false]); ?>
<div class="row" style="width:1220px;margin:20px auto 0 auto;">
    <div class="col-md-8" id="maininfo">
        <?php
            echo $form->field($model, 'title', ['template' => '{label}<div class="layui-input-block">{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input','placeholder'=>'请填写资源标题','id'=>'doc-title'],'labelOptions' => ['class' => 'layui-form-label']]);
        ?>
        <div class="layui-form-item" >
            <label class="layui-form-label">栏目</label>
            <div>
                <?php echo  \app\common\widget\LinkcatWidget::widget(['content_model_id'=>Yii::$app->controller->module->docconfig['content_model_id'],'name'=>'cat_id','id'=>'doc-cat_id','level'=>Yii::$app->controller->module->docconfig['catlevel'],'model'=>$model,'emptyTxts'=>['请选择','请选择','请选择'],'value'=>'','selectClass'=>'form-select original ','blockClass'=>'mb-3 row','unitClass'=>'col-md-'.(12/Yii::$app->controller->module->docconfig['catlevel']),'unitStyle'=>'padding-right:10px;']);?>
            </div>
        </div>
        <div id="ext_type_box" style="display:none"></div>
        <?php
            echo $form->field($model, 'coin_price', ['template' => '{label}<div class="layui-input-inline" >{input}</div><div class="layui-form-mid frex"> <input type="checkbox" id="free" lay-skin="primary" lay-filter="free" title="免费" ></div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input','placeholder'=>'请填写售价','id'=>'doc-coin_price'],'labelOptions' => ['class' => 'layui-form-label']])->label(Yii::$app->controller->module->coinconfig['coin_name'].'价格');
        ?>

        <?php
            echo $form->field($model, 'tags', ['template' => '{label}<div class="layui-input-block">{input} <span class="layui-btn layui-btn-xs layui-bg-blue" id="auto_get_tags" style="margin-top: 5px;">点击获标签</span></div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input','lay-verify'=>'','placeholder'=>'可填写多个,以英文逗号分隔','id'=>'doc-tags'],'labelOptions' => ['class' => 'layui-form-label']]);
        ?>
    </div>
    <div class="col-md-4">
        <div id="thumbbox"  >
        <?php
           echo $form->field($model, 'thumb', ['template' => '{label}<div class="mrl0" style="float:left;margin-left:30px;">{input}<div class="help-block"></div></div>','options' =>['class' => 'mb-3'],'inputOptions' =>['class' => 'form-control ','placeholder'=>'','autocomplete'=>'off'],'labelOptions' => ['class' => 'form-label']])->widget('manks\FileInput', ['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>5,'buttonDivClass'=>'','defaultImage'=>'','buttonTxt'=>'选择封面','fileSingleSizeLimit'=>1024*1024],'imageBlockClass'=>'','fixStyle'=>'margin-left:0 !important;margin-top:0 !important;','containStyle'=>'margin-left:0 !important','helpTips'=>'<ul><li>提示</li><li>1.要求图片简洁，主题与标题一致</li><li>2.支持JPG,PNG格式</li><li>3.图片尺寸（250px*360px）</li><li>4.文件不超过1MB</li></ul>'])->label('');
        ?>
        </div>
    </div>
</div>
<?php
    echo $form->field($model, 'description', ['template' => '{label}<div class="layui-input-block">{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-textarea','placeholder'=>'请输入资源简介'],'labelOptions' => ['class' => 'layui-form-label']])->textarea(['style'=>'height:70px']);
?>

<div class="layui-form-item" id="editorbox" >
    <label class="layui-form-label inline-form-label " >详情</label>
    <div class="layui-input-block" >
        <div class="ueditor" style="margin:15px 0;">
            <?php echo app\common\widget\UeditorWidget::widget(array('id'=>'content','name'=>$id?'DocRealData[content]':'DocData[content]','toolBar'=>'publish','defaultValue'=>$modelData->content,'height'=>'400','allowUploadAttachment'=>1));;?>
        </div>
    </div>
</div>

<div class="layui-form-item" >
    <label class="layui-form-label inline-form-label " >资源类型</label>
    <div class="layui-input-block" >
        <div class="ueditor" style="margin:15px 0;">
            <?php
                echo $form->field($model, 'doc_type', ['template' => '{label}{input}','options' =>['class' => 'col-sm-auto'],'inputOptions' =>['class' => 'form-select ', 'data-dselect-clearable'=>'true','placeholder'=>'','autocomplete'=>'off','id'=>'doc-doc_type','lay-ignore'=>'1'],'labelOptions' => ['class' => 'visually-hidden']])->dropDownList($model->sourceTypeOptions(), ['prompt'=>'请选择']);
            ?>
        </div>
    </div>
</div>

<div id="pan_box" <?php if(($id&&$model->doc_type!=3)||empty($id)){?> style="display: none" <?php }?> >
    <?php
        echo $form->field($model, 'pan_url', ['template' => '{label}<div class="layui-input-block">{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input','placeholder'=>'网盘下载地址','id'=>'pan_url'],'labelOptions' => ['class' => 'layui-form-label']]);
    ?>
    <?php
        echo $form->field($model, 'pan_pwd', ['template' => '{label}<div class="layui-input-block">{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input','placeholder'=>'网盘下载密码','id'=>'pan_url'],'labelOptions' => ['class' => 'layui-form-label']]);
    ?>
</div>

<div class="layui-form-item">
    <div class="layui-input-block">
        <span  id="agree_tips" >
          <input type="checkbox" id="agree" lay-skin="primary" title="同意" checked="checked" lay-filter="agree">
          <a class="aged" href="<?php echo SiteUrl::page(getSysconfigValue('uploaddoc_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->pubagreements->title;?>》</a>
        </span>
    </div>
</div>
<?php if(!empty($id)){?>
    <input id="real"  type="hidden" value="1">
<?php }else{ ?>
    <input id="real"  type="hidden" value="0">
<?php }?>
<input type="hidden" name="id" id="id" value="<?php echo $id;?>">
<div class="layui-form-item">
    <button class="layui-btn" lay-submit lay-filter="up-source"> 发布资源 </button>
</div>
<?php ActiveForm::end(); ?>
<!-- 上传部分结束 -->
<?php echo \app\modules\ucenter\widget\UploadtipWidget::widget(['fileTypeList'=>$fileTypeList,'init_limit_day'=>$init_limit_day,'upload_limit_day'=>$upload_limit_day]); ?>
<script>
    var max_price =  <?php echo $max_price;?>;
</script>
<script src="<?php echo $assetsUrl;?>/js/upload.js"></script>
<script>
$('#doc-doc_type').change(function(){

    if($(this).val()==3)
    {
        $('#pan_box').show();
    }
    else
    {
        $('#pan_box').hide();
    }
})
</script>