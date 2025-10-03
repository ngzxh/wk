<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<script src="<?php echo $assetsUrl;?>/js/sendcode.js"></script>
<div class="login zhao">
    <div class="comform-box zhaomi md2" >
        <div class="step-info">
            <div class="step-item active">
                <span>1</span>
                <span>获取验证码</span>
            </div>
            <div class="step-item">
                <span class="">2</span>
                <span>设置新密码</span>
            </div>
            <div class="step-item">
                <span>3</span>
                <span>修改成功</span>
            </div>
            <div class="linecontainer">
                <div class="line"></div>
            </div>
        </div>
        <div class="zhao-box" id="step1">
            <h2>忘记密码？</h2>
            <div class="tis">通过<?php echo $commonTips;?>验证，重新设置过账号密码</div>
            <form id="setpwd_step1" method="post" class="layui-form" onsubmit="return false;" >
                <div class="layui-form-item">
                    <?php if(Yii::$app->params['openauth']['commonAccountType']=='mobile'){?>
                    <div class="iconfont icon-shouji4"></div>
                    <div class="layui-input-block int marginbt20" >
                        <input  type="text"   name="user_name" id="user_name" class="layui-input int1" placeholder="请输入手机号" autocomplete="off" lay-verify="required|phone|number" lay-verType="tips" data-tips="请输入手机号"  data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>" >
                    </div>
                    <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='email'){?>
                    <div class="iconfont icon-email-line"></div>
                    <div class="layui-input-block int marginbt20" >
                        <input  type="text" name="user_name" id="user_name"  class="layui-input int1"   placeholder="请输入邮箱" autocomplete="off" lay-verify="required|email" lay-verType="tips" data-tips="请输入邮箱"  data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>" >
                    </div>
                    <?php }else if(Yii::$app->params['openauth']['commonAccountType']=='all'){?>
                    <div class="iconfont icon-wode4"></div>
                    <div class="layui-input-block int marginbt20" >
                        <input  type="text" name="user_name" id="user_name" class="layui-input int1"    placeholder="手机号/邮箱" autocomplete="off"  lay-verify="required"  lay-verType="tips" data-tips="请输入手机号或邮箱"  data-type="<?php echo Yii::$app->params['openauth']['commonAccountType'];?>" >
                    </div>
                    <?php }?>
                </div>
                <div class="layui-form-item">
                    <div class="iconfont icon-anquan1"></div>
                    <div class="layui-input-block int">
                         <input  type="text" class="layui-input int1 "  name="code" id="code" placeholder="请输入验证码" autocomplete="off" lay-verify="required|number" lay-verType="tips">
                        <?php  if(Yii::$app->controller->module->smsconfig['open_imgvalid']){?>
                        <button class="yzm" id="trigger_sendcode_btn"  onclick="sendCode($('#sendcode_btn'),'user_name','forgetpwd',common_account_type);" style="display:none">获取验证码</button>
                        <button class="yzm" id="sendcode_btn" >获取验证码</button>
                        <?php }else{ ?>
                        <button class="yzm" id="sendcode_btn" onclick="sendCode(this,'user_name','forgetpwd',common_account_type);">获取验证码</button>
                        <?php }?>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int">
                        <button class="layui-btn submit-btn" lay-filter="setpwd_step1_btn" lay-submit>下一步</button>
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
        <div class="zhao-box" id="step2" style="display:none">
            <h2>设置新密码</h2>
            <div class="tis">您将重新设置过账号密码</div>
            <form id="setpwd_step2" method="post" class="layui-form" onsubmit="return false;" >
                <input type="hidden" id="hash" name="hash">
                <div class="layui-form-item marginbt20">
                    <div class="iconfont icon-anquan1"></div>
                    <div class="layui-input-inline int">
                        <input type="password" name="user_pwd" id="user_pwd" placeholder="请输入您的密码"  class="layui-input int1" lay-verify="required|password"  lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item marginbt20">
                    <div class="iconfont icon-anquan1"></div>
                    <div class="layui-input-inline int">
                        <input type="password" name="confirm_pwd"  id="confirm_pwd" placeholder="请输入确认密码"  class="layui-input int1" lay-verify="required|password"  lay-verType="tips">
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int">
                        <button class="layui-btn submit-btn" lay-filter="setpwd_step2_btn" lay-submit>提交修改</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="zhao-box" id="step3" style="display:none">
            <!-- <div class="iconfont icon-safe-success-1"></div> -->
            <div class="success-tip">
                <img src="<?php echo $assetsUrl;?>/images/xgcg.png">
            </div>
            <div class="cztip">密码重置成功！</div>
            <a class="go-to-land submit-btn" href="<?php echo SiteUrl::login();?>">马上登录</a>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
    var form = layui.form;
    form.render();
    form.verify({
        password: [/^[0-9a-zA-Z_!@#$%^&*?]{6,12}$/,'6～12个字符，区分大小写']
    });

    form.on('submit(setpwd_step1_btn)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            $.post(api_url+"code/checkverifycode", $.extend(data.field, {}),function(res) {
                layer_mobile.close(loading);
                if (res.error == 0)
                {
                    $('#step1').hide();
                    $('#step2').show();
                    $('#step3').hide();
                    $('#hash').val(res.data.hash);
                    $('.step-item').eq(1).addClass('active');
                    $('.login .comform-box .step-info .line').css('width','75%');
                }
                else
                {
                    message(res.msg);
                }
            })
        }
    )
    form.on('submit(setpwd_step2_btn)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            $.post(api_url+"user/resetpwd", $.extend(data.field, {}),function(res) {
                layer_mobile.close(loading);
                if (res.error == 0)
                {
                    $('#step1').hide();
                    $('#step2').hide();
                    $('#step3').show();
                    $('.step-item').eq(2).addClass('active');
                    $('.login .comform-box .step-info .line').css('width','100%');
                }
                else
                {
                    message(res.msg);
                }
            })
        }
    )

})
</script>