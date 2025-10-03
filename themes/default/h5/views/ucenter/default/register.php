<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<script src="<?php echo $assetsUrl;?>/js/sendcode.js"></script>
<div class="login regist">
    <div class="comform-box pd2">
        <div class="content-item" >
            <h2>注册账号</h2>
            <!-- 使用手机号注册 -->
            <div  id="reg_by_phone" style=" display: block " >
                <form class="layui-form" method="post"  onsubmit="return false;">
                    <div class="layui-form-item">
                        <div class="iconfont icon-wode4"></div>
                        <div class="layui-input-block int marginbt20" >
                            <input  type="text" name="nick_name" id="nick_name" class="layui-input int1" placeholder="请填写昵称" autocomplete="off"  lay-verify="required|nick_name" lay-verType="tips">
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <div class="iconfont icon-lock-line"></div>
                        <div class="layui-input-inline int marginbt20">
                            <input  type="password" name="user_pwd"  id="user_pwd" class="layui-input int1" placeholder="输入密码" autocomplete="off"  lay-verify="required|password"  lay-verType="tips">
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <div class="iconfont icon-lock-line"></div>
                        <div class="layui-input-inline int marginbt20">
                            <input  type="password" name="confirm_pwd" id="confirm_pwd" class="layui-input int1" placeholder="确认密码" autocomplete="off"  lay-verify="required|password"  lay-verType="tips">
                        </div>
                    </div>
                    <?php if(Yii::$app->params['openauth']['commonAccountType']=='mobile'){?>
                    <div class="layui-form-item">
                        <div class="iconfont icon-shouji4"></div>
                        <div class="layui-input-block int marginbt20" >
                            <input  type="text" name="user_name" id="user_name" class="layui-input int1" placeholder="请输入手机号" autocomplete="off"  lay-verify="required|phone|number"  lay-verType="tips" data-tips="请输入手机号" data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>">
                        </div>
                    </div>
                    <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='email'){?>
                    <div class="layui-form-item">
                        <div class="iconfont icon-email-line"></div>
                        <div class="layui-input-block int marginbt20" >
                            <input type="text" name="user_name" id="user_name"  class="layui-input int1" placeholder="请输入邮箱" autocomplete="off" lay-verify="required|email"   lay-verType="tips" data-tips="请输入邮箱" data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>">
                        </div>
                    </div>
                    <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='all'){?>
                    <div class="layui-form-item">
                        <div class="iconfont icon-shouji4"></div>
                        <div class="layui-input-block int marginbt20" >
                            <input   type="text" name="user_name" id="user_name" class="layui-input int1"  placeholder="手机号/邮箱" autocomplete="off" lay-verify="required" lay-verType="tips" data-tips="请输入手机号或邮箱" data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>">
                        </div>
                    </div>
                    <?php }?>
                    <div class="layui-form-item">
                        <div class="iconfont icon-anquan1"></div>
                        <div class="layui-input-block int marginbt20" >
                            <input lay-verify="required" type="text" name="code"  id="code" placeholder="输入验证码" autocomplete="off" class="layui-input int1" lay-verType="tips">
                            <?php  if(Yii::$app->controller->module->smsconfig['open_imgvalid']){?>
                                <button class="yzm" id="trigger_sendcode_btn"  onclick="sendCode($('#sendcode_btn'),'user_name','register',common_account_type);" style="display:none">获取验证码</button>
                                <button class="yzm" id="sendcode_btn" >获取验证码</button>
                            <?php }else{ ?>
                                <button class="yzm" id="sendcode_btn" onclick="sendCode(this,'user_name','register',common_account_type);">获取验证码</button>
                            <?php }?>
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <div class="layui-input-block int">
                            <button class="layui-btn submit-btn" lay-filter="register" lay-submit>立即注册</button>
                        </div>
                    </div>
                    <div class="layui-form-item" id="openrule" >
                        <div class="flexcenter">
                            <div class="flexstart">
                                <input type="checkbox" id="rule"   title="已认真阅读并接受" lay-skin="primary"  value="1"  >
                            </div>
                            <a class="rulelink" href="javascript:;" id="agreements">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>用户协议》</a>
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
<script>
var agreements = {title:'<?php echo $agreements->title;?>',content:'<?php echo $agreements->content;?>'};
</script>
<script src="<?php echo $assetsUrl;?>/js/register.js"></script>