<?php
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<div class="czzbi zhuan">
    <!-- 用户中心 -->
    <div class="contact">
        <div class="imgbox">
            <img src="<?php echo getFileUrl(Yii::$app->controller->module->csrconfig['wx_personcode']);?>">
        </div>
        <div class="tips">长按识别·添加客服微信</div>
        <div class="tip">客服在线时间：<?php echo Yii::$app->controller->module->csrconfig['onlinetime'];?></div>
    </div>
</div>
<div style="height: 1rem;"></div>
