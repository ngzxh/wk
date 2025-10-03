<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="uses mybao fenxiao">
    <div class="headt">
        <div class="headtbg flexbetwen">
            <div class="lef">
                <p><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>收益</p>
                <div class="prices"><b><?php echo $coinIncomeInfo[0];?></b>.<?php echo $coinIncomeInfo[1];?></div>
                <div class="flexbetwen">
                    <a href="<?php echo SiteUrl::coin2money();?>" class="czbtn">兑换</a>
                    <a href="<?php echo SiteUrl::coinlog(2);?>" class="mxbtn">明细</a>
                </div>
                <div class="tis">今日收益：<?php echo number_format($todayCoinIncome,2);?></div>
            </div>
            <div class="lef">
                <p>现金收益(元)</p>
                <div class="prices"><b><?php echo $moneyIncomeInfo[0];?></b>.<?php echo $moneyIncomeInfo[1];?></div>
                <div class="flexbetwen">
                    <a href="<?php echo SiteUrl::withdraw();?>" class="czbtn">提现</a>
                    <a href="<?php echo SiteUrl::moneylog();?>" class="mxbtn">明细</a>
                </div>
                <div class="tis">今日收益：<?php echo number_format($todayMoneyIncome,2);?></div>
            </div>
        </div>
    </div>
    <div class="uclist">
        <a href="javascript:;" class="doshare" data-type="common" data-url="<?php echo $shareUrl;?>" data-commission="1">
            <div class="flexstart">
                <span class="iconfont icon-fenxiang14"></span>
                <!-- <span class="iconfont icon-fenxiang3"></span> -->
                <span>分享海报</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::commissionteam();?>">
            <div class="flexstart">
                <span class="iconfont icon-huiyi"></span>
                <span>我的团队</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::commissionorders();?>">
            <div class="flexstart">
                <span class="iconfont icon-dingdan8"></span>
                <span>分销订单</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::coinlog(2);?>">
            <div class="flexstart">
                <span class="iconfont icon-jinbi2"></span>
                <span><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?>明细</span>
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

        <a href="<?php echo SiteUrl::commissionrule();?>">
            <div class="flexstart">
                <span class="iconfont icon-warn-line"></span>
                <span>分销规则</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>

    </div>
</div>
<div style="height: 1rem;"></div>
