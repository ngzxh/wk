<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<?php if(is_array($resultList))foreach($resultList as $result){ ?>
<dl class="clear">
    <a href="<?php echo SiteUrl::newsDetail($result['id']);?>" >
        <div class="flt">
            <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],220,170);?>" >
        </div>
        <div class="rigt">
            <h3 class="tit"><?php echo $result['title'];?></h3>
            <p class="descp"><?php echo $result['description'];?></p>
            <div class="other flexbetwen">
                <div class="flexstart">
                    <span><i class="iconfont icon-liulanjilu"></i><?php echo $result['views'];?></span>
                    <span><i class="iconfont icon-shijian9"></i><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                </div>
            </div>
        </div>
    </a>
</dl>
<?php }?>