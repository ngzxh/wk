<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>

<div class="login bangd address">
    <div class="comform-box login-box bgf md2">
        <div class="login-item beatiupload" style="display: block;">
            <h2>修改资料</h2>
            <div class="tis">您正在修改个人资料</div>
            <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                <?php
                    echo $form->field($model, 'avatar', ['template' => '{input}','options' =>['class' => 'form-group field-user-avatar flexcenter layui-form-item'],'labelOptions' => ['class' => 'layui-form-label']])->widget('manks\FileInput', ['clientOptions' => ['pick' => ['multiple' => false],'uploadType'=>3,'buttonDivClass'=>'layui-input-inline toubtn','defaultImage'=>'','fileSingleSizeLimit'=>1024*1024],'containerClass'=>'upltu','imageBlockClass'=>'inputgroup','imageClass'=>'img-responsive img-thumbnail cus-img','delIconClass'=>'iconfont icon-jianshao1 cusDelImg','chooseButtonClass'=>['class'=>'layui-btn']])->label('');
               ?>

                <?php
                    echo $form->field($model, 'real_name', ['template' => '{label}<div class="layui-input-block int marginbt20" >{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input int1','lay-verify'=>'required|real_name','placeholder'=>'请输入姓名','autocomplete'=>'off'],'labelOptions' => ['class' => 'iconfont icon-wode4']])->label('');
                ?>

                <?php
                    echo $form->field($model, 'nick_name', ['template' => '{label}<div class="layui-input-block int marginbt20" >{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input int1','lay-verify'=>'required|nick_name','placeholder'=>'请输入昵称','autocomplete'=>'off'],'labelOptions' => ['class' => 'iconfont icon-flow-Mark']])->label('');
                ?>

                <?php
                    echo $form->field($model, 'qq', ['template' => '{label}<div class="layui-input-block int marginbt20" >{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input int1','lay-verify'=>'required|number','placeholder'=>'请输入您的QQ号','autocomplete'=>'off'],'labelOptions' => ['class' => 'iconfont icon-qq8']])->label('');
                ?>
                <?php
                    echo $form->field($model, 'weixin', ['template' => '{label}<div class="layui-input-block int marginbt20" >{input}</div>','options' =>['class' => 'layui-form-item'],'inputOptions' =>['class' => 'layui-input int1','lay-verify'=>'required','placeholder'=>'请输入您的微信号','autocomplete'=>'off'],'labelOptions' => ['class' => 'iconfont icon-weixin1']])->label('');
                ?>

                <div class="layui-form-item field-user-sex flexstart">
                    <div class="iconfont icon-gender"></div>
                    <div class="layui-input-inline">
                        <div id="user-sex" class="flexstart" inline role="radiogroup">
                            <div class="male">
                                <input type="radio" name="User[sex]" value="1" title="男" <?php if($model->sex==1){?> checked <?php }?>>
                            </div>
                            <div class="female">
                                <input type="radio" name="User[sex]" value="2" title="女" <?php if($model->sex==2){?> checked <?php }?> >
                            </div>

                        </div>
                    </div>
                </div>
                <?php
                    echo $form->field($model, 'signature', ['template' => '{label}<div class="layui-input-block int marginbt20"  >{input}</div>','options' =>['class' => 'layui-form-item '],'inputOptions' =>['class' => 'layui-textarea int5','placeholder'=>'请输入您的个性签名','maxlength'=>200,'autocomplete'=>'off'],'labelOptions' => ['class' => 'iconfont icon-qianming']])->textarea()->label('');
                ?>

                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-submit lay-filter="changeuserinfo">确定修改</button>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>
<div style="height:2rem;"></div>
<script>
    var accountUrl = '<?php echo SiteUrl::myaccount();?>';
</script>
<script src="<?php echo $assetsUrl;?>/js/account.js"></script>