<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<script src="<?php echo $assetsUrl;?>/js/sendcode.js"></script>
<div class="login bangd">
    <div class="comform-box login-box bgf md2">
        <div class="login-item" style="display: block;">
            <h2>绑定邮箱</h2>
            <div class="tis">通过邮箱验证码来绑定账号邮箱</div>
            <form id="bind_email_mobile_form" method="post" class="layui-form" onsubmit="return false;">
                <div class="layui-form-item">
                    <div class="iconfont  icon-email-line"></div>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  name="emailorphone" id="emailorphone" class="layui-input int1" data-tips=""  placeholder="请输入邮箱" autocomplete="off" lay-verify="required|email"  lay-verType="tips" >
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="iconfont icon-anquan1"></div>
                    <div class="layui-input-inline int">
                        <input  type="text" name="code" id="code" placeholder="请输入验证码" autocomplete="off"   class="layui-input int1" lay-verify="required|number" lay-verType="tips">
                        <?php  if(Yii::$app->controller->module->smsconfig['open_imgvalid']){?>
                        <button class="yzm" id="trigger_sendcode_btn"  onclick="sendCode($('#sendcode_btn'),'emailorphone','common','all');" style="display:none">获取验证码</button>
                        <button class="yzm" id="sendcode_btn" >获取验证码</button>
                        <?php }else{ ?>
                        <button class="yzm" id="sendcode_btn" onclick="sendCode(this,'emailorphone','common','all');"  >获取验证码</button>
                        <?php }?>
                        <input type="hidden" id="return_url" value="<?php echo Yii::$app->request->get(Yii::$app->params['referPageName']);?>"
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block int marginbt20">
                        <button class="layui-btn submit-btn" lay-submit lay-filter="bindEmailMobile" id="bindEmailMobileBtn" >确认绑定</button>
                    </div>
                </div>
            </form>
        </div>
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
            'preInputId'=>'emailorphone',
        ],
    ]);
}
?>
<script>
var accountUrl = '<?php echo SiteUrl::bindaccount();?>';
</script>
<script src="<?php echo $assetsUrl;?>/js/account.js"></script>