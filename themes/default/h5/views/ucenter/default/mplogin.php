<?php
$this->title = $title;
?>
<div class="login">
    <div class="login-top">
        <p>欢迎来到</p>
        <h2><?php echo Yii::$app->controller->module->baseconfig['brand'];?></h2>
    </div>
    <div class="comform-box">
        <div class="content-item">
            <div class="third-way">
                <a href="<?php echo $authUrl;?>" class="wxbt" onclick="showLoad('正在登录中...',10);">
                    <div class="flexstart">
                        <span class="iconfont icon-weixin2"></span>
                        <span>微信授权登录</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
