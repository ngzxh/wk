<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="login bangd address auditbox">
    <div class="comform-box login-box bgf md2 ">
        <div class="login-item" style="display: block;">
            <h2>实名认证</h2>
            <div class="tis">认证通过后将获得更多权限</div>
            <div class="auditoptions">
                <ul>
                    <li>
                        <p class="iconfont icon-gerenrenzheng"></p>
                        <h1>个人认证</h1>
                        <p class="intr">适用于独立的个人用户，拥有独立生产内容的能力</p>
                        <a href="<?php echo SiteUrl::certuser();?>">立即开通</a>
                    </li>
                    <li>
                        <p class="iconfont icon-qiyerenzheng"></p>
                        <h1>企业认证</h1>
                        <p class="intr">适用于具有团队运营能力与拥有大量内容的企业用户</p>
                        <a href="<?php echo SiteUrl::certorg();?>">立即开通</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div style="height:2rem;"></div>
</div>


