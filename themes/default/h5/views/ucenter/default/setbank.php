<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>

<div class="login bangd address setbank">
    <div class="login-tab flexaround">
        <a href="<?php echo SiteUrl::setbank(1);?>" class="hometab <?php if($type==1){?> active <?php }?>">支付宝账户</a>
        <a href="<?php echo SiteUrl::setbank(2);?>" class="hometab <?php if($type==2){?> active <?php }?>">银行账户</a>
    </div>
    <div class="comform-box login-box bgf md2 czzbi zhuan">
        <div class="login-item" style="display: block;">
            <?php if($type==1){?>
            <div class="uc-tab" >
                <div class="tis">请填写与实名信息一致的支付宝账号信息</div>
                <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                <div class="layui-form-item">
                    <label class="iconfont icon-wode4"></label>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  class="layui-input int1" name="alipay_name"  value="<?php echo $real_name;?>"  placeholder="请输入支付宝户名" autocomplete="off" readonly lay-verify="required" lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="iconfont icon-zhifubao6"></label>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  class="layui-input int1" name="alipay_account"  value="<?php echo $userInfo['alipay_account'];?>" placeholder="请输入支付宝账号" autocomplete="off" lay-verify="required" lay-verType="tips" >
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-submit lay-filter="setbank1">确定修改</button>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
            <?php }?>
            <?php if($type==2){?>
            <div class="uc-tab" >
                <div class="tis">请填写与实名信息一致的银行账号信息</div>
                <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                <div class="layui-form-item">
                    <label class="iconfont icon-wode4"></label>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  class="layui-input int1" name="bank_real_name"  value="<?php echo $real_name;?>"  placeholder="请输入户名" autocomplete="off" readonly lay-verify="required" lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="iconfont icon-jianzhu2"></label>
                    <div class="layui-input-block int marginbt20">
                        <select  class="layui-input int1" name="bank_name" lay-verify="required" lay-verType="tips" >
                            <option value="">请选择银行</option>
                            <?php foreach($bankTypes as $bankType){?>
                            <option value="<?php echo $bankType;?>" <?php if($userInfo['bank_name']==$bankType){ ?> selected <?php }?>><?php echo $bankType;?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="iconfont icon-jianzhu2"></label>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  class="layui-input int1" name="bank_branch"  value="<?php echo $userInfo['bank_branch'];?>"  placeholder="请输入分行信息" autocomplete="off" lay-verify="required" lay-verType="tips" >
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="iconfont icon-webicon301"></label>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  class="layui-input int1" name="bank_no"  value="<?php echo $userInfo['bank_no'];?>"  placeholder="请输入银行账号" autocomplete="off" lay-verify="required" lay-verType="tips" >
                    </div>
                </div>

                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-submit lay-filter="setbank2">确认提交</button>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
            <?php }?>
        </div>
    </div>

</div>
<div style="height:2rem;"></div>
<script>
$(document).ready(function(){
    var form = layui.form;
    $(".layui-input").each(function(){
        if(!$(this).hasClass('int1'))
        {
            $(this).addClass('int1');
        }
    })
    form.on('submit(setbank1)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/setbank",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        message(res.msg);
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );
    form.on('submit(setbank2)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/setbank",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        message(res.msg);
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );
})
</script>
