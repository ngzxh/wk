<?php
use app\modules\doc\models\DocReal;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<?php foreach($dataList as $result){?>
<dl class="clear">
    <a href="<?php echo $result['url'];?>">
        <div class="flt">
            <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],320,362);?>">
            <div class="file-label"><img src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png" /></div>
        </div>
        <div class="rigt">
            <h3 class="tit"><?php echo $result['title'];?></h3>
            <p class="descp"><?php echo $result['desc'];?></p>
            <div class="other flexbetwen">
                <div class="flexstart">
                    <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($result['views']);?></span>
                    <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($result['downs']);?></span>
                </div>
                <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($result['coin_price']);?></span>
            </div>
        </div>
    </a>
</dl>
<?php }?>
