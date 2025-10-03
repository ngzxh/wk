<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\common\helpers\Cookie;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\assets\BootstrapAsset;
use app\common\components\SiteUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$bootstrapAsset = BootstrapAsset::register($this);
$bootstrapUrl = $bootstrapAsset->baseUrl;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html data-theme="<?php echo Yii::$app->controller->module->baseconfig['style'];?>">
<head>
    <meta http-equiv=X-UA-Compatible content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1,maximum-scale=1,user-scalable=no" />
    <meta charset="<?php echo CHARSET;?>">
    <title><?= Html::encode($title) ?></title>
    <link rel="shortcut icon" href="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['icon']);?>">
    <link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/iconfont.css" />
    <link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/login.css" />
    <link rel="stylesheet" href="<?php echo $assetsUrl;?>/css/cus.css" />
    <script src="<?php echo $assetsUrl;?>/js/jquery-3.4.1.min.js"></script>
    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_js.php'); ?><?php $this->endContent(); ?>
    <script src="<?php echo $assetsUrl;?>/js/common.js"></script>
    <script src="<?php echo $assetsUrl;?>/js/sendcode.js"></script>
    <?php $this->head() ?>
</head>
<body class="bg">
<?php $this->beginBody() ?>
<div class="login-box wd126" >
    <div class="login-box-detail" >
        <div class="left-ad">
            <img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['loginad']);?>">
        </div>
        <div class="right-box" >
            <!-- 找回密码 -->
            <div class="forgetpwd-box">
                <!-- 获取验证码 -->
                <div id="step1" style="display: block">
                    <div class="login-nav">
                        <span class="login-nav-acative">重置密码</span>
                    </div>
                    <!-- <h2>重置密码</h2> -->
                    <div class="forget-box-detail">
                        <div class="f-nav-line">
                            <div class="f-nav-line-active"></div>
                        </div>
                        <span class="f-nav-item f-nav-item1 f-nav-active">1</span>
                        <span class="f-nav-item f-nav-item2">2</span>
                        <span class="f-nav-item f-nav-item3">3</span>
                    </div>
                    <form id="setpwd_step1" method="post" class="layui-form" onsubmit="return false;" >
                        <div class="longinput mt60">
                            <?php if(Yii::$app->params['openauth']['commonAccountType']=='mobile'){?>
                                <i class="iconfont sjicon icon-shouji4"></i>
                                <input class="input-text layui-input f-text" lay-verify="required|phone|number"  type="text" name="user_name" id="user_name" placeholder="请输入手机号" autocomplete="off" data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>">
                            <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='email'){?>
                                <i class="iconfont sjicon icon-email-line"></i>
                                <input class="input-text layui-input f-text" lay-verify="required|email"  type="text" name="user_name" id="user_name" placeholder="请输入邮箱" autocomplete="off"  data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>" >
                            <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='all'){?>
                                <i class="iconfont sjicon icon-wode4"></i>
                                <input class="input-text layui-input f-text" lay-verify="required"  type="text" name="user_name" id="user_name" placeholder="手机号/邮箱" autocomplete="off"  data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>" >
                            <?php }?>
                        </div>

                        <div class="longinput">
                            <i class="iconfont icon-anquan1"></i>
                            <input class="input-text layui-input f-code" type="text"  lay-verify="required|number" name="code" id="code" placeholder="请输入验证码" autocomplete="off">
                            <?php  if(Yii::$app->controller->module->smsconfig['open_imgvalid']){?>
                                <button class="send-code forget-sendcode" id="trigger_sendcode_btn"  onclick="sendCode($('#sendcode_btn'),'user_name','forgetpwd',common_account_type);" style="display:none">获取验证码</button>
                                <button class="send-code forget-sendcode" id="sendcode_btn" >获取验证码</button>
                            <?php }else{ ?>
                                <button class="send-code  forget-sendcode" id="sendcode_btn" onclick="sendCode(this,'user_name','forgetpwd',common_account_type);">获取验证码</button>
                            <?php }?>
                        </div>
                        <button class="f-button" lay-filter="setpwd_step1_btn" lay-submit>下一步</button>
                        <?php
                        if(Yii::$app->controller->module->smsconfig['open_imgvalid']){
                            echo \easydowork\rotateCaptcha\CaptchaWidget::widget([
                                'id'=>Yii::$app->params['capcha'],
                                'name'=>Yii::$app->params['capcha'],
                                'captchaOptions' => [
                                    'theme'                 => '#07f', // 验证码主色调
                                    'title'                 => '安全验证',
                                    'desc'                  => '拖动滑块，使图片角度为正',
                                    'width'                 => 305, // 验证界面的宽度
                                    'successClose'          => 1500, // 验证成功后页面关闭时间
                                    'timerProgressBar'      => true, // 验证成功后关闭时是否显示进度条
                                    'timerProgressBarColor' => '#07f', // 进度条颜色
                                    'url' => [
                                        //type参数辨别请求类型
                                        'create' => Url::to(['/site/captcha', 'type' => 'create'],true),// 获取验证码信息
                                        'check'  => Url::to(['/site/captcha', 'type' => 'check'],true),// 验证
                                    ],
                                    'btnId'=>'sendcode_btn',
                                    'triggerBtnId'=>'trigger_sendcode_btn',
                                    'preInputId'=>'user_name',
                                ],
                            ]);
                        }
                        ?>
                    </form>
                </div>
                <div id="step2" style="display: none">
                    <!-- <h2>设置新密码</h2> -->
                    <div class="login-nav">
                        <span class="login-nav-acative">修改密码</span>
                    </div>
                    <div class="forget-box-detail">
                        <div class="f-nav-line">
                            <div class="f-nav-line-active1"></div>
                        </div>
                        <span class="f-nav-item f-nav-item1 f-nav-active">1</span>
                        <span class="f-nav-item f-nav-item2 f-nav-active">2</span>
                        <span class="f-nav-item f-nav-item3">3</span>
                    </div>
                    <form id="setpwd_step2" method="post" class="layui-form" onsubmit="return false;" >
                        <input type="hidden" id="hash" name="hash">
                        <div class="longinput mt60">
                            <i class="iconfont icon-mbmima"></i>
                            <input class="input-text layui-input" lay-verify="required|password" type="password" name="user_pwd"  id="user_pwd" placeholder="请输入密码" autocomplete="off">
                            <i class="iconfont kesee see1 on icon-kejian"></i>
                        </div>
                        <div class="longinput">
                            <i class="iconfont icon-mbmima"></i>
                            <input class="input-text layui-input" lay-verify="required|password" type="password" name="confirm_pwd"  id="confirm_pwd" placeholder="请确认密码" autocomplete="off">
                            <i class="iconfont kesee see2 on icon-kejian"></i>
                        </div>
                        <button class="f-button" lay-filter="setpwd_step2_btn" lay-submit>提交修改</button>
                    </form>
                </div>
                <div  id="step3" style="display: none">
                    <!-- <h2>重置成功</h2> -->
                    <div class="login-nav">
                        <span class="login-nav-acative">修改成功</span>
                    </div>
                    <div class="forget-box-detail">
                        <div class="f-nav-line">
                            <div class="f-nav-line-active2"></div>
                        </div>
                        <span class="f-nav-item f-nav-item1 f-nav-active">1</span>
                        <span class="f-nav-item f-nav-item2 f-nav-active">2</span>
                        <span class="f-nav-item f-nav-item3 f-nav-active">3</span>
                    </div>
                    <!-- <div class="iconfont icon-safe-success-1"></div> -->
                    <div class="success-tip">
                        <img src="<?php echo $assetsUrl;?>/images/xgcg.png" />
                        密码重置成功
                    </div>
                    <button class="f-button" onclick="window.location.href='<?php echo SiteUrl::login();?>';">去登录</button>
                </div>
                <div class="otherloginways txtcenter">
                    <div class="sonbox1">
                        <span>已有账号？</span>
                        <a href="<?php echo SiteUrl::login();?>" class="regebtn">立即登录</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->endBody() ?>
<script src="<?php echo $assetsUrl;?>/js/forgetpwd.js"></script>
</body>
</html>
<?php $this->endPage() ?>