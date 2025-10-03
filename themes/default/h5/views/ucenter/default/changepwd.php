<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="login bangd gaimi">
    <div class="comform-box login-box bgf md2">
        <div class="login-item" style="display: block;">
            <h2>修改密码</h2>
            <div class="tis">您正在修改密码</div>
            <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
              <div class="layui-form-item ">
                    <div class="iconfont icon-anquan1"></div>
                    <div class="layui-input-block int marginbt20">
                        <input type="password"  id="old_pwd" name="old_pwd"  lay-verify="required|password" placeholder="请输入原密码" autocomplete="off" class="layui-input  int1" lay-verType="tips"></div>
                </div>

                <div class="layui-form-item ">
                    <div class="iconfont icon-anquan1"></div>
                    <div class="layui-input-block int marginbt20">
                        <input type="password"  id="user_pwd" name="user_pwd"  lay-verify="required|password" placeholder="请输入新密码" autocomplete="off" class="layui-input  int1" lay-verType="tips"></div>
                </div>

                <div class="layui-form-item ">
                    <div class="iconfont icon-anquan1"></div>
                    <div class="layui-input-block int marginbt20">
                        <input type="password"  id="confirm_pwd" name="confirm_pwd"  lay-verify="required|password" placeholder="请确认新密码" autocomplete="off" class="layui-input  int1" lay-verType="tips"></div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-submit lay-filter="changepwd">提交修改</button>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
    <div style="height: 1rem;"></div>
</div>
<div style="height:2rem;"></div>
<script>
var accountUrl = '<?php echo SiteUrl::myaccount();?>';
</script>
<script src="<?php echo $assetsUrl;?>/js/account.js"></script>
