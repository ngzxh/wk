<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="uses myyh">
    <div class="innertop pd2">
        <span class="iconfont icon-left-line" id="goback"></span>
        <h2 class="title">我的账号</h2>
    </div>
    <div style="height: .9rem;"></div>
    <!-- 用户中心 -->
    <div class="uclist">
        <a href="<?php echo SiteUrl::myinfo();?>">
            <div class="flexstart">
                <span class="iconfont icon-mbzl"></span>
                <span>个人资料</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo !empty($model->user_pwd)?SiteUrl::changepwd():SiteUrl::forgetpwd();?>">
            <div class="flexstart">
                <span class="iconfont icon-lock-line"></span>
                <span>修改密码</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::certindex();?>">
            <div class="flexstart">
                <span class="iconfont icon-renzheng1"></span>
                <span>实名认证</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <a href="<?php echo SiteUrl::bindaccount();?>">
            <div class="flexstart">
                <span class="iconfont icon-shouji4"></span>
                <span>账号绑定</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <?php if(Yii::$app->controller->module->docconfig['paperdoc']||Yii::$app->controller->module->shoppingconfig['open']){?>
        <a href="javascript:;">
            <div class="flexstart">
                <span class="iconfont icon-mbdizhi"></span>
                <span>收货地址</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
        <?php }?>
        <a href="<?php echo SiteUrl::setbank();?>">
            <div class="flexstart">
                <span class="iconfont icon-a-yuemingxi2x"></span>
                <span>提现账户</span>
            </div>
            <div class="flexend">
                <span class="iconfont icon-right-line"></span>
            </div>
        </a>
    </div>
    <a href="<?php echo SiteUrl::logout();?>" class="tuibtn">退出</a>
</div>
<div style="height: 1rem;"></div>