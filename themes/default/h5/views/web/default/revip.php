<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
?>
<div class="vip czzbi vipbox">
    <div class="vip-head xufei">
        <!-- 已登录 -->
        <div class="my-header">
            <div class="mybg">
                <div class="tops flexbetwen astart">
                    <div class="flexstart">
                        <img class="onerror" src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],120,120);?>">
                        <div class="uc-usermsg">
                            <p><?php echo Yii::$app->controller->userInfo['nick_name'];?></p>
                            <p>有限期至 <?php echo Yii::$app->controller->userInfo['vip_info']['expire_time']==0?'永久':get_date(Yii::$app->controller->userInfo['vip_info']['expire_time'],'Y-m-d');?></p>
                        </div>
                    </div>
                    <?php if(Yii::$app->controller->userInfo['vip_info']['expire_time']==0){?>
                    <div class="tips1"><?php echo Yii::$app->controller->userInfo['vip_name'];?></div>
                    <?php }else{ ?>
                    <div class="tips1"><?php echo Yii::$app->controller->userInfo['vip_name'];?> <?php echo (Yii::$app->controller->userInfo['vip_info']['expire_time']<TIMESTAMP)?'已到期':'' ?></div>
                    <?php }?>
                </div>
                <div class="botoms flexbetwen">
                    <div class="flexstart">
                        <div class="cont1">
                            <span class="num"><?php echo $downNum;?></span>
                            <span class="dec">下载<?php echo Yii::$app->controller->module->docconfig['docname']; ?></span>
                        </div>
                        <?php if(Yii::$app->controller->userInfo['vip_info']['expire_time']==0){?>
                        <div class="cont1">
                            <span class="num">无限</span>
                            <span class="dec">特权天数</span>
                        </div>
                        <?php }else{ ?>
                        <div class="cont1">
                            <span class="num"><?php echo ceil((Yii::$app->controller->userInfo['vip_info']['expire_time']-TIMESTAMP)/(24*3600));?></span>
                            <span class="dec">特权天数</span>
                        </div>
                        <?php }?>

                        <div class="cont1">
                            <span class="num"><?php echo Yii::$app->controller->userInfo['allpoint'];?></span>
                            <span class="dec">获得<?php echo Yii::$app->controller->module->pointconfig['point_name'];?></span>
                        </div>
                    </div>
                    <a class="xufeibtn dopay_btn" href="javascript:;">立即续费</a>
                </div>
            </div>
        </div>
    </div>
    <div class="privilege-container xuf cznum">
        <form id="payform" class="layui-form layui-form-pane" onsubmit="return false;" method="post" >
            <h2><span>会员专属六大特权</span></h2>
            <!-- <div class="tipps">开通VIP  海量精品免费下载</div> -->
            <?php
                $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/h5/views/layouts/_viprights.php');$this->endContent();
            ?>
            <?= \app\common\widget\PayWidget::widget(['act'=>'buyvip','selVipType'=>$selVipType,'return_url'=>SiteUrl::vip()]) ?>
            <div class="payment-btn" id="dopay_btn" >
                <span>立即续费<span class="total" id="price">￥<?php echo $selVipType->price;?></span>
                <?php if($selVipType->old_price>$selVipType->price){?>
                    <span class="yuan" id="price1">原价￥<?php echo $selVipType->old_price;?></span>
                <?php }?>
                </span>
            </div>
            <div class="layui-form-item agrees">
                <input type="checkbox" id="rule" lay-skin="primary" title="已阅读并同意" checked="checked">
                <a href="javascript:;" id="agreements">《<?php echo $agreements->title;?>》</a>
            </div>
        </form>
    </div>
</div>
<div style="height: 1rem;"></div>
<?php
//开启了海报，显示分享图标
if(Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on']){ ?>
<div class="posterBtnBlock doshare" data-type="common" data-url="<?php echo $shareUrl;?>" data-commission="<?php echo Yii::$app->controller->module->commissionconfig['on']?'1':'0';?>" style="z-index:999" >
    <div class="inviteBtn">
        <i class="iconfont icon-ico2"></i><p class="btntxt"><?php echo Yii::$app->controller->module->commissionconfig['on']?'分享':'分享';?></p>
    </div>
</div>
<?php }?>
<script>
var agreements = {title:'<?php echo $agreements->title;?>',content:'<?php echo $agreements->content;?>'};
$(document).ready(function(){
    //用户协议
    $(document).on("click", "#agreements", function(){
        var index = layer_mobile.open({
            title:agreements.title,
            content: '<div style="text-align:left">'+agreements.content+'</div>',
            btn: ['我已知晓']
        });
        $('#layui-m-layer_mobile'+index).addClass('bigcontentbox');
    })

})
</script>