<?php
use yii\widgets\ActiveForm;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
?>
<div class="login bangd address setbank withdrawbox">
    <div class="comform-box login-box bgf md2 czzbi zhuan">
        <div class="login-item" style="display: block; margin: 0.2rem 0.2rem 1.8rem 0.2rem; ">
            <div class="uc-tab" >
                <div class="share-banner">
                    <img class="bg" src="<?php echo $assetsUrl;?>/images/sign-bg.webp">
                    <div class="share-user fl">
                        <div class="share-avatar fl">
                            <a href="javascript:;">
                                <img src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],120,120);?>" >
                            </a>
                        </div>
                        <div class="share-info fl">
                            <h3>邀好友注册，赚分销返佣！</h3>
                            <p>已邀请<span><?php echo $inviteNum;?></span>位好友注册</p>
                        </div>
                    </div>
                </div>

                <div class="share-main">
                    <div>
                        <strong>分销规则</strong>
                    </div>
                    <div>
                        <p>
                            1.&nbsp;通过转发推广链接或海报邀请好友进入平台，好友购买<?php echo Yii::$app->controller->module->docconfig['docname'];?>或开通<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>后，您将获得成交价格相应比例的收益分成；<br>
                            2.&nbsp;<?php echo Yii::$app->controller->module->docconfig['docname'];?>订单分成比例：一级返佣<b class="red"><?php echo $commissionConfig['doc_commission_level1_rate'];?>%</b>，二级返佣<b class="red"><?php echo $commissionConfig['doc_commission_level2_rate'];?>%</b>；<br>
                            3.&nbsp;<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>订单分成比例：：一级返佣<b class="red"><?php echo $commissionConfig['docvip_commission_level1_rate'];?>%</b>，二级返佣<b class="red"><?php echo $commissionConfig['docvip_commission_level2_rate'];?>%</b>；<br>
                            4.&nbsp;<?php echo Yii::$app->controller->module->baseconfig['brand'];?>拥有对此规则一切解释权。
                        </p>
                    </div>
                    <div>
                        <strong>推广海报：</strong>
                        <span class="doshare" data-type="common" data-url="<?php echo $shareUrl;?>">获取海报</span>
                    </div>
                    <div>
                        <strong>推广链接：</strong>
                        <span class="invite" data-clipboard-text="<?php echo $shareUrl;?>"><?php echo $shareUrl;?></span>
                    </div>
                    <?php if(Yii::$app->controller->module->posterconfig['text1']){?>
                        <div>
                            <strong>示例文案：</strong>
                            <span class="invite" data-clipboard-text="<?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text1']);?>"><?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text1']);?></span>
                        </div>
                    <?php }?>
                    <?php if(Yii::$app->controller->module->posterconfig['text2']){?>
                        <div>
                            <strong>示例文案：</strong>
                            <span class="invite" data-clipboard-text="<?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text2']);?>"><?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text2']);?></span>
                        </div>
                    <?php }?>
                    <?php if(Yii::$app->controller->module->posterconfig['text3']){?>
                        <div>
                            <strong>示例文案：</strong>
                            <span class="invite" data-clipboard-text="<?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text3']);?>"><?php echo str_replace('{link}',$shareUrl,Yii::$app->controller->module->posterconfig['text3']);?></span>
                        </div>
                    <?php }?>
                </div>
                <?php $form = ActiveForm::begin(['options' => ['class' => 'layui-form','onsubmit'=>'return false;'], 'enableClientValidation' => false]); ?>
                <div class="layui-form-item" style="display: none">
                    <label class="iconfont icon-link-line"></label>
                    <div class="layui-input-block int marginbt20">
                        <input type="text"  class="layui-input int1"  id="link" readonly value="<?php echo $shareUrl;?>"  >
                    </div>
                </div>
                <div class="layui-form-item" style="display: none">
                    <div class="layui-input-block int  <?php if(!Yii::$app->controller->module->posterconfig['on']){ ?> marginbt20 <?php }?>">
                        <button class="layui-btn submit-btn invite-copybtn" >复制链接</button>
                    </div>
                    <?php if(Yii::$app->controller->module->posterconfig['on']){ ?>
                        <div class="layui-input-block int marginbt20">
                            <button class="layui-btn submit-btn doshare" data-type="common" data-url="<?php echo $shareUrl;?>" style="background:#ddd;">分享海报</button>
                        </div>
                    <?php }?>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo $pluginsUrl;?>/clipboard/clipboard.min.js"></script
<div style="height:2rem;"></div>
<script>
//复制链接
$('.invite-copybtn').click(function(){
    var Url2=document.getElementById("link").value;
    var oInput = document.createElement('input');
    oInput.value = Url2;
    document.body.appendChild(oInput);
    oInput.select(); // 选择对象
    document.execCommand("Copy"); // 执行浏览器复制命令
    oInput.className = 'oInput';
    oInput.style.display='none';
    message('复制成功');
})
$(function () {
    // 邀请好友注册
    $('.invite').on('click', function () {
        var invite = $(this).attr('data-clipboard-text').replace('\\n', '\n');
        $(this).attr('data-clipboard-text', invite);
        var clipboard = new ClipboardJS(".invite");
        clipboard.on('success', function(e) {
            message('已复制成功啦，赶快分享给好朋友吧~~ ');
        });
        clipboard.on('error', function(e) {
            message('您的浏览器可能不支持，请手动复制~~ ');
        });
    });
});

</script>

