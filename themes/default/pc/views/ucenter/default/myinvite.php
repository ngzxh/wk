<?php
use app\common\components\SiteUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
?>
<div class="main-con w1060">
    <div class="row fenxiao">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                  <!--  <h4 class="card-title">我的推广</h4>-->
                    <div class="share-main share-banner fr" >
                        <img class="bg" src="<?php echo $assetsUrl;?>/images/sign-bg.webp" width="490">
                        <div class="share-user fl">
                            <div class="share-avatar fl" style="display:none;">
                                <a href="javascript:;"><img src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],120,120);?>"></a>
                            </div>
                            <div class="share-info fl">
                                <h3>邀好友注册，赢<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>特权！</h3>
                                <p>已邀请<span><?php echo $inviteNum;?></span>位好友注册</p>
                            </div>
                        </div>
                        <div class="share-desc fr">
                            <p>邀请好友赢<span><?php echo Yii::$app->controller->module->baseconfig['viptit'];?></span>特权</p>
                            <p>赶快行动吧！</p>
                        </div>
                    </div>
                    <div class="layui-tab-content myfen_con myfen_con1" style="display:none;">
                        <form class="layui-form" method="post">
                            <div class="layui-form-item flexstart">
                                <label class="layui-form-label" style="color:#fff;">推广链接</label>
                                <div class="btniput">
                                    <input class="layui-input" id="link" readonly="" value="<?php echo $shareUrl;?>" type="text">
                                </div>
                                <button class="userInvite-linkCopy layui-btn febtn1" type="button" title="复制链接" data-clipboard-target="#link">复制链接</button> <span class="userInvite-linktips" style="color:#5FB878;display:none">复制成功√</span>
                                <?php if(Yii::$app->controller->module->posterconfig['on']){ ?>
                                    <button class="layui-btn posterBtn febtn2 doshare"  type="button" data-type="common" data-url="<?php echo $shareUrl;?>">分享海报</button>
                                <?php } ?>
                            </div>
                        </form>
                        <img class="febgt" src="<?php echo $assetsUrl;?>/images/fenbg.png">
                    </div>
                    <div class="share-main share-rule fr">
                        <div>
                            <strong>活动规则</strong>
                        </div>
                        <div>
                            <p>1.&nbsp;邀请人数满足<?php echo Yii::$app->controller->module->posterconfig['invitenum'];?>后，联系网站右侧在线客服进行审核，并获得<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>特权；<br>
                                2.&nbsp;同IP段下邀请好友注册，只统计3位；<br>
                                3.&nbsp;采取不正常手段恶意刷取邀请数量的用户，将永久冻结账号。恶意注册包括：相同IP多次注册、相同设备多次注册、短时间内大量注册等；<br>
                                4.&nbsp;您可通过QQ&nbsp;,MSN&nbsp;,QQ空间&nbsp;,微博&nbsp;,花瓣，邮件&nbsp;,论坛&nbsp;,博客等方式推荐给您的小伙伴；<br>
                                5.&nbsp;<?php echo Yii::$app->controller->module->baseconfig['brand'];?>拥有对本次活动的一切解释权。
                            </p>
                        </div>
                        <div>
                            <strong>推广海报：</strong>
                            <span class="posterBtn doshare" data-type="common" data-url="<?php echo $shareUrl;?>">获取海报</span>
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


                    <h4 class="card-title" style="margin-top:20px;">我邀请的好友</h4>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_start.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable.php'); ?><?php $this->endContent(); ?>
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctable_end.php'); ?><?php $this->endContent(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])){  echo \app\common\widget\ShareWidget::widget(); } ?>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_uctablejs.php'); ?><?php $this->endContent(); ?>
<script src="<?php echo $pluginsUrl;?>/clipboard/clipboard.min.js?v=11"></script>
<script>
$(function(){
    var clip = new ClipboardJS('.userInvite-linkCopy');
    clip.on('success', function(e) {
        message("复制成功√");
        //$('.userInvite-linktips').show();
        e.clearSelection();
    });
    // 邀请好友注册
    $('.invite').on('click', function () {
        var invite = $(this).attr('data-clipboard-text').replace('\\n', '\n');
        $(this).attr('data-clipboard-text', invite);
        var clipboard = new ClipboardJS(".invite");
        clipboard.on('success', function(e) {
            message('已复制成功啦，赶快分享给好朋友吧~~ ')
        });
        clipboard.on('error', function(e) {
            message('您的浏览器可能不支持，请手动复制~~ ')
        });
    });
})
</script>