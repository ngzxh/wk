<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="uses mybao shouyi ">
    <div class="headt">
        <div class="headtbg flexbetwen">
            <div class="lef">
                <p><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>收益</p>
                <div class="prices"><b><?php echo $coinInfo[0];?></b>.<?php echo $coinInfo[1];?></div>
                <div class="flexbetwen">
                    <a href="<?php echo SiteUrl::coin2money();?>" class="czbtn">兑换</a>
                    <a href="<?php echo SiteUrl::coinlog(2);?>" class="mxbtn">明细</a>
                </div>
                <div class="tis">今日收益：<?php echo number_format($todayCoinIncome,2);?></div>
            </div>
            <div class="lef">
                <p>现金收益(元)</p>
                <div class="prices"><b><?php echo $moneyInfo[0];?></b>.<?php echo $moneyInfo[1];?></div>
                <div class="flexbetwen">
                    <a href="<?php echo SiteUrl::withdraw();?>" class="czbtn">提现</a>
                    <a href="<?php echo SiteUrl::moneylog();?>" class="mxbtn">明细</a>
                </div>
                <div class="tis">今日收益：<?php echo number_format($todayMoneyIncome,2);?></div>
            </div>
        </div>
    </div>
    <div class="uclist">
        <a href="<?php echo SiteUrl::coinlog(2);?>">
            <div class="flexstart">
                <span class="iconfont icon-jinbi2"></span>
                <span><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>明细</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::coin2money();?>">
            <div class="flexstart">
                <span class="iconfont icon-eduzhuanhuan"></span>
                <span><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>兑换</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::moneylog();?>">
            <div class="flexstart">
                <span class="iconfont icon-shouzhimingxicaifuhongbaoyue1"></span>
                <span>余额明细</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::withdraw();?>">
            <div class="flexstart">
                <span class="iconfont icon-a-yuetixian2x"></span>
                <span>余额提现</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
    </div>
</div>
<div style="height: 1rem;"></div>