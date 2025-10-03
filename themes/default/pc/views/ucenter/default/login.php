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
            <?php if((Yii::$app->params['openauth']['commonAccount']||Yii::$app->params['openauth']['fastAccount'])&&Yii::$app->params['openauth']['openMpLogin']){?>
            <div class="login-mode" id="loginmode_1" <?php if(Yii::$app->params['openauth']['firstLoginWay']=='mp'){?> style="display: none" <?php }?>>
                <a href="javascript:;">
                    <span class="iconfont icon-zhijiao-triangle"></span>
                    <span class="iconfont icon-erweima"></span>
                </a>
                <span class="logintips">微信扫码登录在这里<i class="iconfont icon-jiantouyou"></i></span>
            </div>
            <div class="login-mode comlogin-mode" id="loginmode_2" <?php if(Yii::$app->params['openauth']['firstLoginWay']=='account'||Yii::$app->params['openauth']['firstLoginWay']=='fastaccount'){?> style="display: none" <?php }?>>
                <a href="javascript:;">
                    <span class="iconfont icon-zhijiao-triangle"></span>
                    <span class="iconfont icon-diannao"></span>
                </a>
                <span class="logintips">账号密码登录在这里<i class="iconfont icon-jiantouyou"></i></span>
            </div>
            <?php }?>
            <!-- 微信登录 -->
            <?php if(Yii::$app->params['openauth']['openMpLogin']){?>
            <div class="qrcode-login-box" id="qrcodelogin" style="display:<?php echo Yii::$app->params['openauth']['firstLoginWay']=='mp'?'block':'none';?>;">
                <div class="login-nav mb60">
                    <span class="login-nav-acative">微信登录</span>
                </div>
                <div class="wxshowma">
                    <div class="expire"  id="expire_tips">
                        <div class="refresh">二维码已失效<br><a href="javascript:;"  class="refresh-code">刷新</a></div>
                        <div class="bg"></div>
                    </div>
                    <img src="<?php echo $assetsUrl;?>/images/big-loading.gif" class="qrcode" id="qrcode_load"/>
                    <img src="" class="qrcode" id="qrcode" style="display:none"/>
                    <img class="iconwx" src="<?php echo $assetsUrl;?>/images/icon_wx.png">
                </div>
                <div class="tips"><?php echo Yii::$app->params['openauth']['openMpSubLogin']?'打开微信，点击“扫一扫”，关注公众号':'打开微信，点击“扫一扫”';?></div>
                <div class="tipsdec flexaround">
                    <span><i class="iconfont icon-anquan1"></i>安全</span>
                    <span><i class="iconfont icon-shandianjisu"></i>高效</span>
                    <span><i class="iconfont icon-iconfontscan"></i>便捷</span>
                </div>
                <?php if(Yii::$app->params['openauth']['fastAccount']||Yii::$app->params['openauth']['openQqLogin']){?>
                <div class="otherloginways mianlogin flexaround">
                    <?php if(Yii::$app->params['openauth']['fastAccount']){?>
                    <a href="javascript:;" class="mianmibtn">
                        <span class="iconfont icon-jiesuo register1 register3"></span>免密登录
                    </a>
                    <?php }?>
                    <?php if(Yii::$app->params['openauth']['openQqLogin']){?>
                    <a href="javascript:;" onclick="diyLoading('正在通过QQ登录');timeGoto(qqlogin_url,1000);">
                        <span class="iconfont icon-qq21 register1"></span>QQ登录
                    </a>
                    <?php }?>
                </div>
                <?php }?>
            </div>
            <?php }?>
            <!-- 账号登陆 -->
            <?php if(Yii::$app->params['openauth']['commonAccount']){?>
            <div class="tel-login-box" id="mobilelogin" style="display:<?php echo Yii::$app->params['openauth']['firstLoginWay']=='account'?'block':'none';?>;" >
                <div class="login-nav">
                    <span class="login-nav-acative">账号登录</span>
                </div>
                <form  class="layui-form mt60" method="post"  onsubmit="return false;"  >
                    <div class="longinput">
                        <?php if(Yii::$app->params['openauth']['commonAccountType']=='mobile'){?>
                        <i class="iconfont icon-shouji4"></i>
                        <input class="input-text usericon layui-input" lay-verify="required|phone|number"  type="text" name="user_name" id="user_name" placeholder="请输入手机号" autocomplete="off" >
                        <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='email'){?>
                            <i class="iconfont icon-email-line"></i>
                            <input class="input-text usericon layui-input" lay-verify="required|email"  type="text" name="user_name" id="user_name" placeholder="请输入邮箱" autocomplete="off" >
                        <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='all'){?>
                            <i class="iconfont icon-wode4"></i>
                            <input class="input-text usericon layui-input" lay-verify="required"  type="text" name="user_name" id="user_name" placeholder="手机号/邮箱" autocomplete="off" >
                        <?php }?>
                    </div>
                    <div class="longinput">
                        <i class="iconfont icon-lock-line"></i>
                        <input class="input-text pwdicon layui-input" lay-verify="required|password" type="password" name="user_pwd"  id="user_pwd" placeholder="请输入密码" autocomplete="off">
                        <i class="iconfont kesee seez on icon-kejian"></i>
                    </div>
                    <div class="rules flexbetwen">
                        <div class="rulesl flexstart">
                            <input class="layui-form-checkbox" type="checkbox"  id="rember" name="rember" lay-skin="primary" value="1"   >
                            <label class="rember" for="rember" style="padding-top: 5px;">下次自动登录</label>
                        </div>
                        <a href="<?php echo SiteUrl::forgetpwd();?>" class="forgetbtn"><span>忘记密码</span></a>
                    </div>
                    <button class="normal-btn" lay-filter="commonlogin" lay-submit>立即登录</button>
                </form>
                <div class="otherloginways flexbetwen">
                    <div class="otherl">
                        <?php if(Yii::$app->params['openauth']['fastAccount']){?>
                        <a href="javascript:;" class="mianmibtn">
                            <span class="iconfont icon-jiesuo register1 register3"></span>免密登录
                        </a>
                        <?php }?>
                        <?php if(Yii::$app->params['openauth']['openQqLogin']){?>
                        <a href="javascript:;" onclick="diyLoading('正在通过QQ登录');timeGoto(qqlogin_url,1000);">
                            <span class="iconfont icon-qq21 register1"></span>QQ登录
                        </a>
                        <?php }?>
                    </div>
                    <div class="sonbox1" >
                        <span>没有账号？</span>
                        <a href="<?php echo SiteUrl::register();?>" class="regebtn">立即注册</a>
                    </div>
                </div>
            </div>
            <?php }?>
            <!-- 免密登录 -->
            <?php if(Yii::$app->params['openauth']['fastAccount']){?>
            <div class="tel-login-box" id="mobile_mianmi_box" style="display:<?php echo Yii::$app->params['openauth']['firstLoginWay']=='fastaccount'?'block':'none';?>;">
                <div class="login-nav">
                    <span class="login-nav-acative">免密登录</span>
                </div>
                <form id="mianmi_form" method="post" class="layui-form mt60" onsubmit="return false;" >
                    <div class="longinput">
                        <?php if(Yii::$app->params['openauth']['fastAccountType']=='mobile'){?>
                            <i class="iconfont sjicon icon-shouji4"></i>
                            <input class="layui-input" lay-verify="required|phone|number"  type="text" name="fast_user_name" id="fast_user_name" placeholder="请输入手机号" autocomplete="off" data-tips="请输入手机号"  data-type="<?php echo Yii::$app->params['openauth']['fastAccountType'];?>">
                        <?php }else if(Yii::$app->params['openauth']['fastAccountType']=='email'){?>
                            <i class="iconfont sjicon icon-email-line"></i>
                            <input class="layui-input" lay-verify="required|email"  type="text" name="fast_user_name" id="fast_user_name" placeholder="请输入邮箱" autocomplete="off" data-tips="请输入邮箱"  data-type="<?php echo Yii::$app->params['openauth']['fastAccountType'];?>" >
                        <?php }else if(Yii::$app->params['openauth']['fastAccountType']=='all'){?>
                            <i class="iconfont sjicon icon-wode4"></i>
                            <input class="layui-input" lay-verify="required"  type="text" name="fast_user_name" id="fast_user_name" placeholder="手机号/邮箱" autocomplete="off" data-tips="请输入手机号或邮箱"  data-type="<?php echo Yii::$app->params['openauth']['fastAccountType'];?>">
                        <?php }?>
                    </div>
                    <div class="longinput flexbetwen aend">
                        <i class="iconfont icon-anquan1"></i>
                        <input class="input-text code layui-input" lay-verify="required" type="text" name="code"  id="code" placeholder="输入验证码" autocomplete="off">
                        <?php  if(Yii::$app->controller->module->smsconfig['open_imgvalid']){?>
                            <button class="send-code" id="trigger_sendcode_btn"  onclick="sendCode($('#sendcode_btn'),'fast_user_name','login',fast_account_type);" style="display:none">获取验证码</button>
                            <button class="send-code" id="sendcode_btn" >获取验证码</button>
                        <?php }else{ ?>
                            <button class="send-code" id="sendcode_btn" onclick="sendCode(this,'fast_user_name','login',fast_account_type);">获取验证码</button>
                        <?php }?>
                    </div>
                    <button class="normal-btn mt80" id="mianmi_btn" lay-filter="fastlogin" lay-submit>登录/注册</button>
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
                                'preInputId'=>'fast_user_name',
                            ],
                        ]);
                    }
                    ?>
                </form>
                <?php if(Yii::$app->params['openauth']['openQqLogin']||Yii::$app->params['openauth']['openMpLogin']){?>
                <div class="otherloginways mianlogin flexaround">
                    <?php if(Yii::$app->params['openauth']['openQqLogin']){?>
                    <a href="javascript:;" onclick="diyLoading('正在通过QQ登录');timeGoto(qqlogin_url,1000);">
                        <span class="iconfont icon-qq21 register1"></span>QQ登录
                    </a>
                    <?php }?>
                    <?php if(Yii::$app->params['openauth']['openMpLogin']){?>
                    <a href="javascript:;" class="weixinbtn">
                        <span class="iconfont icon-weixin11 register1 wexin1"></span>微信登录
                    </a>
                    <?php }?>
                </div>
                <?php }?>
            </div>
            <?php }?>
        </div>
    </div>
</div>
<?php $this->endBody() ?>
<script src="<?php echo $assetsUrl;?>/js/login.js"></script>
<?php
echo Yii::$app->controller->module->baseconfig['stats'];
?>
</body>
</html>
<?php $this->endPage() ?>