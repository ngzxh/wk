<?php
use app\common\components\SiteUrl;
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
                <?php if(Yii::$app->params['openauth']['openMpLogin']&&check_micromsg()){?>
                <a href="<?php echo $wxloginUrl;?>" class="wxbt" onclick="showLoad('正在登录中...',10);">
                    <div class="flexstart">
                        <span class="iconfont icon-weixin2"></span>
                        <span>微信授权登录</span>
                    </div>
                </a>
                <?php }?>
                <?php  if(Yii::$app->params['openauth']['m_openQqLogin']){?>
                <a href="javascript:;" class="qqbt" onclick="messageLocation('正在通过QQ登录',qqlogin_url,2000);">
                    <div class="flexstart">
                        <span class="iconfont icon-qq21"></span>
                        <span>QQ授权登录</span>
                    </div>
                </a>
                <?php }?>
                <a href="<?php echo SiteUrl::login();?>" class="zhbt">
                    <div class="flexstart">
                        <span class="iconfont icon-wode6"></span>
                        <span>账号登录/注册</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
