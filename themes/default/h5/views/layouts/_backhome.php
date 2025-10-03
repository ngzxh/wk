<?php
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<!--
<div class="outin">
    <div class="back_home">
        <img src="<?php echo $assetsUrl;?>/images/homes.png" onclick="location.href='<?php echo APP_URL;?>'">
    </div>
    <?php if(Yii::$app->controller->module->csrconfig['wxkf_url']){?>
        <div class="back_home kefu">
            <img src="<?php echo $assetsUrl;?>/images/kfs.png" onclick="location.href='<?php echo Yii::$app->controller->module->csrconfig['wxkf_url'];?>'">
        </div>
    <?php }?>
</div>
-->