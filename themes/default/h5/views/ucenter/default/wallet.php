<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="uses mybao">
    <!-- 用户中心 -->
    <div class="headt">
        <div class="headtbg flexbetwen">
            <div class="lef">
                <p><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>余额</p>
                <div class="prices"><b><?php echo $coinInfo[0];?></b>.<?php echo $coinInfo[1];?></div>
                <div class="flexbetwen">
                    <a href="<?php echo SiteUrl::coincharge(SiteUrl::wallet());?>" class="czbtn">充值</a>
                    <a href="<?php echo SiteUrl::coinlog(1);?>" class="mxbtn">明细</a>
                </div>
            </div>
            <div class="lef">
                <p><?php echo Yii::$app->controller->module->pointconfig['point_name'];?>余额</p>
                <div class="prices"><b><?php echo $pointInfo[0];?></b>.<?php echo $pointInfo[1];?></div>
                <div class="flexbetwen">
                    <a href="<?php echo SiteUrl::point2coin();?>" class="czbtn">兑换</a>
                    <a href="<?php echo SiteUrl::pointlog();?>" class="mxbtn">明细</a>
                </div>
            </div>
        </div>

    </div>
    <div class="uclist">
        <a href="<?php echo SiteUrl::coincharge(SiteUrl::wallet());?>">
            <div class="flexstart">
                <span class="iconfont icon-chongzhi6"></span>
                <span><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>充值</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::coinlog();?>">
            <div class="flexstart">
                <span class="iconfont icon-zhanghumingxi"></span>
                <span><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>明细</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>

        <a href="<?php echo SiteUrl::point2coin();?>">
            <div class="flexstart">
                <span class="iconfont icon-eduzhuanhuan"></span>
                <span><?php echo Yii::$app->controller->module->pointconfig['point_name'];?>兑换</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::pointlog();?>">
            <div class="flexstart">
                <span class="iconfont icon-shouzhimingxicaifuhongbaoyue1"></span>
                <span><?php echo Yii::$app->controller->module->pointconfig['point_name'];?>明细</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::duivip();?>">
            <div class="flexstart">
                <span class="iconfont icon-vipkehu"></span>
                <span>兑换<?php echo Yii::$app->controller->module->baseconfig['viptit'];?></span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
    </div>

</div>
<div style="height: 1rem;"></div>
