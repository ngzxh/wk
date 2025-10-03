<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\modules\doc\models\DocReal;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<?php foreach($resultList as $result){?>
<a href="<?php echo SiteUrl::colDetail($result['id']);?>" >
    <li class="item">
        <div class="item-left">
            <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],470,300);?>">
        </div>
        <div class="item-right">
            <div class="tit"><?php echo $result['title']?></div>
            <p class="descp"><?php echo $result['description']?></p>
            <div class="other flexbetwen">
                <div class="flexstart">
                    <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($result['views']);?></span>
                    <?php if(!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
                    <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($result['downs']);?></span>
                    <?php }else{ ?>
                    <span><i class="iconfont icon-doc-line"></i><?php echo $result['doc_num'];?>篇</span>
                    <?php }?>
                </div>
                <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                <span><i class="iconfont icon-shijian9"></i><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                <?php }else{ ?>
                <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($result['coin_price']);?></span>
                <?php }?>
            </div>
        </div>
    </li>
</a>
<?php } ?>