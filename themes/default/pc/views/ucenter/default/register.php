<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\common\helpers\Cookie;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\assets\BootstrapAsset;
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
            <div class="right-box">
                <!-- 注册 -->
                <div class="tel-login-box regist">
                    <div class="login-nav">
                        <span class="login-nav-acative">注册账号</span>
                    </div>
                    <form id="register_form" method="post" class="layui-form mt15" onsubmit="return false;" >
                        <input type="hidden" id="<?php echo Yii::$app->params['shareArgName'];?>" name="<?php echo Yii::$app->params['shareArgName'];?>" value="<?php echo Cookie::getInitCls()->getCookie(Yii::$app->params['shareArgName']);?>">
                        <input type="hidden" id="<?php echo Yii::$app->params['referPageName'];?>" name="<?php echo Yii::$app->params['referPageName'];?>" value="<?php echo Cookie::getInitCls()->getCookie(Yii::$app->params['referPageName']);?>">
                        <div class="longinput">
                            <?php if(Yii::$app->params['openauth']['commonAccountType']=='mobile'){?>
                            <i class="iconfont sjicon icon-shouji4"></i>
                            <input class="layui-input" lay-verify="required|phone|number"  type="text" name="user_name" id="user_name" placeholder="请输入手机号" autocomplete="off" data-tips="请输入手机号" data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>">
                            <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='email'){?>
                            <i class="iconfont sjicon icon-email-line"></i>
                           <input class="layui-input" lay-verify="required|email"  type="text" name="user_name" id="user_name" placeholder="请输入邮箱" autocomplete="off" data-tips="请输入邮箱" data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>">
                            <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='all'){?>
                             <i class="iconfont sjicon icon-shouji4"></i>
                            <input class="layui-input" lay-verify="required"  type="text" name="user_name" id="user_name" placeholder="手机号/邮箱" autocomplete="off" data-tips="请输入手机号或邮箱" data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>">
                            <?php }?>
                        </div>
                        <div class="longinput">
                            <i class="iconfont icon-wode4"></i>
                            <input class="input-text layui-input"  lay-verify="required|nick_name" type="text" name="nick_name" id="nick_name" placeholder="请填写昵称" autocomplete="off">
                        </div>
                        <div class="longinput">
                            <i class="iconfont icon-lock-line"></i>
                            <input class="input-text layui-input" lay-verify="required|password" type="password" name="user_pwd"  id="user_pwd" placeholder="输入密码" autocomplete="off">
                            <i class="iconfont kesee seerg on icon-kejian"></i>
                        </div>
                        <div class="longinput">
                            <i class="iconfont icon-lock-line"></i>
                            <input class="input-text layui-input" lay-verify="required|password" type="password" name="confirm_pwd" id="confirm_pwd" placeholder="确认密码" autocomplete="off">
                            <i class="iconfont kesee seergq on icon-kejian"></i>
                        </div>
                        <div class="longinput flexbetwen aend">
                            <i class="iconfont icon-anquan1"></i>
                            <input class="input-text code layui-input" lay-verify="required" type="text" name="code"  id="code" placeholder="输入验证码" autocomplete="off">
                            <?php  if(Yii::$app->controller->module->smsconfig['open_imgvalid']){?>
                             <button class="send-code" id="trigger_sendcode_btn"  onclick="sendCode($('#sendcode_btn'),'user_name','register',common_account_type);" style="display:none">获取验证码</button>
                             <button class="send-code" id="sendcode_btn" >获取验证码</button>
                            <?php }else{ ?>
                            <button class="send-code" id="sendcode_btn" onclick="sendCode(this,'user_name','register',common_account_type);">获取验证码</button>
                            <?php }?>
                        </div>
                        <div class="rules flexstart">
                            <input class="layui-form-checkbox" type="checkbox" id="rule" lay-skin="primary" checked="checked">
                            <span class="flexstart">
                                <span>阅读并接受</span>
                                <a href="<?php echo SiteUrl::page(getSysconfigValue('user_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》</a>及 <a href="<?php echo SiteUrl::page(getSysconfigValue('privacy_agreements_cat_id'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>隐私权保护声明》</a>
                            </span>
                        </div>
                        <button class="normal-btn mt80" id="register_btn" lay-filter="register" lay-submit >立即注册</button>
                        <div class="otherloginways " style="text-align: center;">
                            <div class="sonbox1">
                                <span>已有账号？</span>
                                <a href="<?php echo SiteUrl::login();?>" class="regebtn">立即登录</a>
                            </div>
                        </div>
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
            </div>
        </div>
    </div>
    <?php $this->endBody() ?>
<script src="<?php echo $assetsUrl;?>/js/register.js"></script>
</body>
</html>
<?php $this->endPage() ?>