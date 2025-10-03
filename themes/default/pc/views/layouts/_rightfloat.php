<?php
use app\common\components\SiteUrl;
use app\common\helpers\Identify;
use app\modules\ucenter\models\User;
//生成分享链接
if(Identify::hasLogined()&&Yii::$app->controller->module->commissionconfig['on'])
{
    $data_id = Identify::getUserInfo(NULL,'user_id');
    $table_name = User::shortTableName();
    $shareLog = createShareNo($table_name,$data_id,$data_id);
    $shareUrl = SiteUrl::home($shareLog->share_no);
}
else
{
    $shareUrl = SiteUrl::home();
}
?>
<!-- 浮动 -->
<div class="right-btn">
    <?php if(Yii::$app->controller->module->floatAd&&Yii::$app->controller->moduleName!='ucenter'){?>
    <div class="jactive">
        <a href="<?php echo Yii::$app->controller->module->floatAd['url'];?>" >
            <img src="<?php echo getFileUrl(Yii::$app->controller->module->floatAd['thumb']);?>">
        </a>
    </div>
    <?php }?>
    <div class="borde">
        <div class="service row acenter jcenter">
            <div class="service-icon"><i class="iconfont icon-kefu7"></i>客服</div>
            <div class="service-pic column acenter" style="display: none;">
                <i class="iconfont icon-right-s"></i>
                <img class="mt15" width="100" src="<?php echo getFileUrl(Yii::$app->controller->module->csrconfig['wx_personcode']);?>">
                <p class="fontS12">微信扫一扫联系客服</p>
            </div>
        </div>
        <div class="service wechat row acenter jcenter">
            <div class="wechat-icon"><i class="iconfont icon-ai-weixin"></i>关注</div>
            <div class="service-pic column acenter" style="display: none;">
                <i class="iconfont icon-right-s"></i>
                <?php if(Yii::$app->controller->module->csrconfig['wx_mpapi']){?>
                <img class="mt15" width="100" src="<?php echo SiteUrl::mpSubCode();?>">
                <?php }else{?>
                <img class="mt15" width="100" src="<?php echo getFileUrl(Yii::$app->controller->module->csrconfig['wx_mpcode']);?>">
                <?php }?>
                <p class="fontS12">关注我们</p>
            </div>
        </div>
        <?php
        //VIP开通页显示分享分销图标
        if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])&&Yii::$app->controller->moduleName=='web'&&(Yii::$app->controller->actionName=='vip'||Yii::$app->controller->actionName=='search')){?>
        <div class="service share  row acenter jcenter doshare" data-type="common" data-url="<?php echo $shareUrl;?>" data-commission="<?php echo Yii::$app->controller->module->commissionconfig['on']?'1':'0';?>">
            <div class="share-icon"><i class="iconfont icon-rizhi"></i><?php echo Yii::$app->controller->module->commissionconfig['on']?'分享<small class="i-tips" style="">赏</small>':'分享';?></div>
        </div>
        <?php  } ?>
        <?php  if(!Yii::$app->controller->module->docconfig['forbidden_upload']){ ?>
        <a href="<?php echo SiteUrl::upload();?>" class="service feedback row acenter jcenter" >
            <div class="feedback-icon"><i class="iconfont icon-yunshangchuan1"></i>发布</div>
        </a>
        <?php }?>
        <div class="service gotop row acenter jcenter" style="display: none;">
            <div class="top-icon"><i class="iconfont icon-31huidaodingbu"></i>顶部</div>
        </div>
    </div>
</div>
<?php
//VIP开通页显示分享分销图标
if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])&&Yii::$app->controller->moduleName=='web'&&(Yii::$app->controller->actionName=='vip'||Yii::$app->controller->actionName=='search'))
{
    echo \app\common\widget\ShareWidget::widget();
}
?>