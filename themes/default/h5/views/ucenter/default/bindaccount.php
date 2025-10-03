<?php
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="czzbi zhuan">
    <?php if(Yii::$app->params['openauth']['openMpLogin']&&check_micromsg()){?>
    <div class="bindaccount-box">
        <div class="top">
            <div class="imgbox">
                <img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['wapshortlogo']);?>">
            </div>
            <div class="iconfont  icon-link-line  bindflag"></div>
            <div class="iconfont  icon-weixin11  bind-wx"></div>
        </div>
        <div class="tips"><?php echo $bindWx?'您已绑定微信,可使用微信快捷登录':'绑定后可使用微信快捷登录';?></div>
        <button type="button" class="bind-wx" <?php if(!$bindWx){ ?> onclick="messageLocation('正在绑定微信','<?php echo $tobindMpUrl;?>',2000);" <?php }?> ><?php echo $bindWx?'已绑定':'绑定微信';?></button>
    </div>
    <?php }?>
    <div class="bindaccount-box">
        <div class="top">
            <div class="imgbox">
                <img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['wapshortlogo']);?>">
            </div>
            <div class="iconfont  icon-link-line  bindflag"></div>
            <div class="iconfont  icon-shouji8 bind-mob"></div>
        </div>
        <div class="tips"><?php echo $model->mobile?'您已绑定手机：'.$model->mobile:'绑定后可使用手机快捷登录，接收重要通知';?></div>
        <button type="button" class="bind-mob" onclick="messageLocation('跳转至绑定手机页','<?php echo $bindMobUrl;?>',2000);"><?php echo $model->mobile?'已绑定':'绑定手机';?></button>
    </div>

    <div class="bindaccount-box">
        <div class="top">
            <div class="imgbox">
                <img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['wapshortlogo']);?>">
            </div>
            <div class="iconfont  icon-link-line  bindflag"></div>
            <div class="iconfont  icon-xiaoxitongzhi bind-yx"></div>
        </div>
        <div class="tips"><?php echo $model->email?'您已绑定邮箱：'.$model->email:'绑定后可使用邮箱快捷登录，接收重要通知';?></div>
        <button type="button" class="bind-yx" onclick="messageLocation('跳转至绑定邮箱页','<?php echo $bindEmailUrl;?>',2000);"><?php echo $model->email?'已绑定':'绑定邮箱';?></button>
    </div>

    <?php if(Yii::$app->params['openauth']['openQqLogin']){?>
    <div class="bindaccount-box">
        <div class="top">
            <div class="imgbox">
                <img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['wapshortlogo']);?>">
            </div>
            <div class="iconfont icon-link-line bindflag"></div>
            <div class="iconfont icon-qq21 bind-qq"></div>
        </div>
        <div class="tips"><?php echo $bindQq?'您已绑定QQ,可使用QQ快捷登录':'绑定后可使用QQ快捷登录';?></div>
        <button class="btq bind-qq" type="button"  <?php if(!$bindQq){ ?>  onclick="messageLocation('正在绑定QQ',qqlogin_url,2000);"  <?php }?> ><?php echo $bindQq?'已绑定':'绑定QQ';?></button>
    </div>
    <?php }?>
    <?php if(Yii::$app->params['mp']['openmsg']&&check_micromsg()){?>
    <div class="bindaccount-box">
        <div class="top">
            <div class="imgbox">
                <img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['wapshortlogo']);?>">
            </div>
            <div class="iconfont  icon-link-line  bindflag"></div>
            <div class="iconfont  icon-xiaoxi10  bind-wxxx"></div>
        </div>
        <div class="tips"><?php echo $bindMpmsg?'您已绑定微信,可接收微信消息通知':'绑定后可接收微信消息通知';?></div>
        <button type="button" class="bind-wxxx"  <?php if(!$bindMpmsg){ ?>  onclick="messageLocation('正在绑定微信消息','<?php echo $bindMpmsgUrl;?>',2000);"  <?php }?>><?php echo $bindMpmsg?'已绑定':'绑定微信消息';?></button>
    </div>
    <?php }?>
    <div style="height: 1.5rem;"></div>
</div>
