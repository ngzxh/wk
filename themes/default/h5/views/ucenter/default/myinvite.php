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
<style>
.invitelist .lefs{width:5.8rem;display:inline-block}
.invitelist .tit{display:inline-block;}
.invitelist .tit img{width:0.8rem;border-radius:50%;}
.invitelist .date{display:inline-block;float:right;padding-top:0.1rem;}
</style>
<div class="login bangd address setbank withdrawbox">
    <div class="login-tab flexaround">
        <a href="<?php echo SiteUrl::myinvite(1);?>" class="hometab <?php if($tab==1){?> active <?php }?>">邀请奖励</a>
        <a href="<?php echo SiteUrl::myinvite(2);?>" class="hometab <?php if($tab==2){?> active <?php }?>">邀请记录</a>
    </div>
    <div class="comform-box login-box bgf md2 czzbi zhuan">
        <div class="login-item" style="display: block; <?php if($tab==1){?>margin: 0rem 0.2rem 1.8rem 0.2rem; <?php }?>">
            <?php if($tab==1){?>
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
                            <h3>邀好友注册，赢<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>特权！</h3>
                            <p>已邀请<span><?php echo $inviteNum;?></span>位好友注册</p>
                        </div>
                    </div>
                </div>

                <div class="share-main">
                    <div>
                        <strong>活动规则</strong>
                    </div>
                    <div>
                        <p>
                            1.&nbsp;邀请人数满足<?php echo Yii::$app->controller->module->posterconfig['invitenum'];?>后，联系网站在线客服进行审核，并获得<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>特权；<br>
                            2.&nbsp;同IP段下邀请好友注册，只统计3位；<br>
                            3.&nbsp;采取不正常手段恶意刷取邀请数量的用户，将永久冻结账号。恶意注册包括：相同IP多次注册、相同设备多次注册、短时间内大量注册等；<br>
                            4.&nbsp;您可通过QQ&nbsp;,MSN&nbsp;,QQ空间&nbsp;,微博&nbsp;,花瓣，邮件&nbsp;,论坛&nbsp;,博客等方式推荐给您的小伙伴；<br>
                            5.&nbsp;<?php echo Yii::$app->controller->module->baseconfig['brand'];?>拥有对本次活动的一切解释权。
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
            <?php }?>
            <?php if($tab==2){?>
                <div class="uc-tab" >
                    <!-- 没有消息 -->
                    <?php if(empty($dataList)){?>
                        <div class="nonedec">
                            <div class="noimg"><img src="<?php echo $assetsUrl;?>/images/no.png">
                                <p>暂无数据</p>
                            </div>
                        </div>
                    <?php }else{ ?>
                        <div class="ddlis invitelist" id="content_list">
                            <?php foreach($dataList as $result){?>
                                <li class="flexbetwen">
                                    <a href="javascript:;">
                                        <div class="lefs" >
                                            <h2 class="tit" >
                                                <img src="<?php echo $result['avatar'];?>" >
                                                <?php echo $result['nick_name'];?>
                                            </h2>
                                            <div class="date" >
                                                <em class="iconfont icon-shijian9"></em>
                                                <?php echo $result['register_time'];?>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            <?php }?>
                        </div>
                    <?php }?>
                </div>
            <?php }?>
        </div>
    </div>
    <?php
    if($pageCount>1)
    {
        echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
    }
    ?>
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

