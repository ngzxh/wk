<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<script src="<?php echo $assetsUrl;?>/js/sendcode.js"></script>

<div class="login">
    <?php if(Yii::$app->params['openauth']['commonAccount']&&Yii::$app->params['openauth']['fastAccount']){?>
    <div class="login-tab flexaround">
        <?php if(Yii::$app->params['openauth']['commonAccount']){?>
        <a href="javascript:;" class="hometab <?php echo Yii::$app->params['openauth']['firstLoginWay']!='fastaccount'?'active':'';?>">登　录</a>
        <?php }?>
        <?php if(Yii::$app->params['openauth']['fastAccount']){?>
        <a href="javascript:;" class="hometab <?php echo Yii::$app->params['openauth']['firstLoginWay']=='fastaccount'?'active':'';?>">免　密</a>
        <?php }?>
    </div>
    <?php }?>
    <div class="comform-box login-box bgf md2" <?php if(!(Yii::$app->params['openauth']['commonAccount']&&Yii::$app->params['openauth']['fastAccount'])){?> style="margin-top:0.5rem;"  <?php }?>>
        <?php if(Yii::$app->params['openauth']['commonAccount']){?>
        <div class="login-item zhshow" style="display:<?php echo Yii::$app->params['openauth']['firstLoginWay']!='fastaccount'?'block':'none';?>;">
            <h2>账号登录</h2>
            <div class="tis">用已有账号和密码登录</div>
            <form class="layui-form moblogin"  method="post"  onsubmit="return false;" style="display:block;">
                <div class="layui-form-item">
                    <div class="iconfont icon-wode4"></div>
                    <div class="layui-input-block int marginbt20" >
                        <input class="layui-input int1" placeholder="<?php echo $commonTips;?>" autocomplete="off" lay-verify="<?php echo $layVerify;?>" type="text" name="user_name" id="user_name"  lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="iconfont icon-lock-line"></div>
                    <div class="layui-input-inline int">
                        <input  class="layui-input int1" placeholder="请输入密码"  autocomplete="off"  lay-verify="required|password" type="password" name="user_pwd"  id="user_pwd"   lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-filter="commonlogin" lay-submit >登　录</button>
                    </div>
                </div>
            </form>
        </div>
        <?php }?>
        <?php if(Yii::$app->params['openauth']['fastAccount']){?>
        <div class="login-item" style="display: <?php echo Yii::$app->params['openauth']['firstLoginWay']=='fastaccount'?'block':'none';?>;">
            <h2>免密登录</h2>
            <div class="tis">未注册账号，验证后将自动创建账户</div>
            <form class="layui-form milogin"  method="post"  onsubmit="return false;" style="display:block;">
                <div class="layui-form-item">
                    <?php if(Yii::$app->params['openauth']['fastAccountType']=='mobile'){?>
                    <div class="iconfont icon-shouji4"></div>
                    <div class="layui-input-block int marginbt20" >
                        <input   class="layui-input int1" lay-verify="required|phone|number" type="text" name="fast_user_name" id="fast_user_name" placeholder="请输入手机号" autocomplete="off" lay-verType="tips" data-tips="请输入手机号"  data-type="<?php echo Yii::$app->params['openauth']['fastAccountType'];?>" >
                    </div>
                    <?php }else if(Yii::$app->params['openauth']['fastAccountType']=='email'){?>
                    <div class="iconfont icon-email-line"></div>
                    <div class="layui-input-block int marginbt20" >
                        <input   class="layui-input int1" lay-verify="required|email" type="text" name="fast_user_name" id="fast_user_name" placeholder="请输入邮箱" autocomplete="off" lay-verType="tips" data-tips="请输入邮箱"  data-type="<?php echo Yii::$app->params['openauth']['fastAccountType'];?>" >
                    </div>
                    <?php }else if(Yii::$app->params['openauth']['fastAccountType']=='all'){?>
                    <div class="iconfont icon-wode4"></div>
                    <div class="layui-input-block int marginbt20" >
                        <input   class="layui-input int1" lay-verify="required" type="text" name="fast_user_name" id="fast_user_name" placeholder="手机号/邮箱" autocomplete="off" lay-verType="tips" data-tips="请输入手机号或邮箱"  data-type="<?php echo Yii::$app->params['openauth']['fastAccountType'];?>" >
                    </div>
                    <?php }?>
                </div>
                <div class="layui-form-item">
                    <div class="iconfont icon-anquan1"></div>
                    <div class="layui-input-inline int">
                        <input class="layui-input int1"  lay-verify="required|number" type="text"  name="code" id="code" placeholder="请输入验证码" autocomplete="off"  lay-verType="tips">
                        <?php  if(Yii::$app->controller->module->smsconfig['open_imgvalid']){?>
                        <button class="yzm" id="trigger_sendcode_btn"  onclick="sendCode($('#sendcode_btn'),'fast_user_name','login',fast_account_type);" style="display:none">获取验证码</button>
                        <button class="yzm" id="sendcode_btn" >获取验证码</button>
                        <?php }else{ ?>
                        <button class="yzm" id="sendcode_btn" onclick="sendCode(this,'fast_user_name','login',fast_account_type);">获取验证码</button>
                        <?php }?>
                    </div>
                </div>

                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-filter="fastlogin" lay-submit>登　录</button>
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
                            'preInputId'=>'fast_user_name',
                        ],
                    ]);
                }
                ?>
            </form>
        </div>
        <?php }?>
    </div>
    <div class="login_des flexbetwen">
        <a href="<?php echo SiteUrl::forgetpwd();?>" class="flink">忘记密码</a>
        <a href="<?php echo SiteUrl::register();?>" class="flink1">注册新账号</a>
    </div>
    <div class="logintip">登录代表您已阅读并同意<a href="javascript:;" id="agreements">《平台服务协议》</a>和<a href="javascript:;" id="privacy">《隐私条款》</a></div>
</div>
<script>
var agreements = {title:'<?php echo $agreements->title;?>',content:'<?php echo $agreements->content;?>'};
var privacy = {title:'<?php echo $privacy->title;?>',content:'<?php echo $privacy->content;?>'};
</script>
<script src="<?php echo $assetsUrl;?>/js/login.js"></script>
<?php
echo Yii::$app->controller->module->wapconfig['stats'];
?>