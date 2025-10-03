<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="uses">
    <!-- 用户中心 -->
    <div class="uc-headerbox pd2">
        <!-- 已登录 -->
        <div class="uc-header">
            <div class="uc-header-left">
                <img class="onerror" src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],120,120);?>">
                <div class="uc-usermsg">
                    <p><?php echo Yii::$app->controller->userInfo['nick_name'];?></p>
                    <p>ID <?php echo Yii::$app->controller->userInfo['user_name'];?></p>
                </div>
            </div>
            <?php if(Yii::$app->controller->userInfo['vip_name']){?>
            <div class="vip-entrance">
                <span class="iconfont icon-mbvip"></span>
                <span><?php echo Yii::$app->controller->userInfo['vip_name'];?></span>
            </div>
            <?php }?>
        </div>
        <div class="uc-moneybox two">
            <div class="uc-m-item">
                <a href="<?php echo SiteUrl::coinlog();?>">
                    <p><?php echo number_format(Yii::$app->controller->userInfo['coin'],2);?></p>
                    <p><?php echo Yii::$app->controller->module->coinconfig['coin_name'];?></p>
                </a>
            </div>
            <!--
            <div class="uc-m-item">
                <a href="<?php echo SiteUrl::moneylog();?>">
                    <p><?php echo number_format(Yii::$app->controller->userInfo['money'],2);?></p>
                    <p>现金</p>
                </a>
            </div>
             -->
            <div class="uc-m-item">
                <a href="<?php echo SiteUrl::pointlog();?>">
                    <p><?php echo intval(Yii::$app->controller->userInfo['point']);?></p>
                    <p><?php echo Yii::$app->controller->module->pointconfig['point_name'];?></p>
                </a>
            </div>
        </div>

    </div>
    <div class="uclist">
        <a href="<?php echo SiteUrl::docpaylog();?>">
            <div class="flexstart">
                <span class="iconfont icon-xiazai26"></span>
                <span>我的下载</span>
            </div>
            <div class="flexend">
                <?php if($docpayNum>0){ ?><span class="numdec"><?php echo $docpayNum;?></span><?php }?>
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::wallet();?>">
            <div class="flexstart">
                <span class="iconfont icon-qianbao9"></span>
                <span>我的钱包</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::myorder();?>">
            <div class="flexstart">
                <span class="iconfont icon-dingdan9"></span>
                <span>购买记录</span>
            </div>
            <div class="flexend">
                <?php if($orderNum>0){ ?><span class="numdec"><?php echo $orderNum;?></span><?php } ?>
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::mymsg();?>">
            <div class="flexstart">
                <span class="iconfont icon-xiaoxi4"></span>
                <span>我的消息</span>
            </div>
            <div class="flexend">
                <?php if(Yii::$app->controller->userInfo['msgcount']){?>
                <span class="numdec"><?php echo Yii::$app->controller->userInfo['msgcount'];?></span>
                <?php } ?>
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::myfavorite();?>">
            <div class="flexstart">
                <span class="iconfont icon-shoucang4"></span>
                <span>我的收藏</span>
            </div>
            <div class="flexend">
                <?php if($favorNum>0){ ?><span class="numdec"><?php echo $favorNum;?></span><?php }?>
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::myaccount();?>">
            <div class="flexstart">
                <span class="iconfont icon-31wode"></span>
                <span>我的账号</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <?php  if(Yii::$app->controller->module->baseconfig['open_vip']){ ?>
        <a href="<?php echo SiteUrl::vip();?>">
            <div class="flexstart">
                <span class="iconfont icon-vipkehu"></span>
                <span>会员中心</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <?php }?>
    </div>
    <div class="uclist con2">
        <?php if(Yii::$app->controller->module->commissionconfig['on']){?>
        <a href="<?php echo SiteUrl::mycommission();?>">
            <div class="flexstart">
                <span class="iconfont icon-fenxiao"></span>
                <span style="position:relative">分销中心<small class="icon-zhuan">赚</small></span>
            </div>
           <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <?php } ?>

        <a href="<?php echo SiteUrl::myinvite();?>">
            <div class="flexstart">
                <span class="iconfont icon-guanzhu3"></span>
                <span>邀请奖励</span>
            </div>
            <div class="flexend">
                <?php if($inviteNum>0){ ?><span class="numdec"><?php echo $inviteNum;?></span><?php }?>
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>

        <?php if(Yii::$app->controller->userInfo['open_upload']||Yii::$app->controller->module->commissionconfig['open']){?>
        <a href="<?php echo SiteUrl::income();?>">
            <div class="flexstart">
                <span class="iconfont icon-eduzhuanhuan"></span>
                <span>我的收益</span>
            </div>
            <div class="flexend">
                <span class="numdes">￥<?php echo number_format(Yii::$app->controller->userInfo['money'],2);?></span>
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <?php }?>
        <a href="<?php echo SiteUrl::contact();?>">
            <div class="flexstart">
                <span class="iconfont icon-kefu5"></span>
                <span>联系客服</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::help();?>" style="display:none">
            <div class="flexstart">
                <span class="iconfont icon-shujufenxi-liuliangfenxi"></span>
                <span>问题帮助</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
    </div>

</div>
<div style="height: 1rem;"></div>
