<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\modules\doc\models\DocReal;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>
<?php if(is_array($resultList))foreach($resultList as $result){ ?>
<dl class="clear">
    <a href="<?php echo $result['doc_type']==1?SiteUrl::docDetail($result['id']):SiteUrl::colDetail($result['id']);?>">
        <div class="flt">
            <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],320,362);?>">
            <div class="file-label"><img src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png" /></div>
        </div>
        <div class="rigt">
            <h3 class="tit"><?php echo $result['title'];?></h3>
            <p class="descp"><?php echo $result['description'];?></p>
            <div class="other flexbetwen">
                <div class="flexstart">
                    <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($result['views']);?></span>
                    <?php if(Yii::$app->controller->module->docconfig['hidedowns']){ if($result['page_num']||$result['packfiles']){ ?>
                        <span><i class="iconfont icon-flow-owner"></i><?php echo DocReal::getShowPageNum($result['page_num'],$result['ext'],string2array($result['packfiles']),'文件');?></span>
                    <?php }}else{ ?>
                        <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($result['downs']);?></span>
                    <?php }?>
                </div>
                <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                    <span><i class="iconfont icon-shijian9"></i><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                <?php }else{ ?>
                    <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($result['coin_price']);?></span>
                <?php }?>
            </div>
        </div>
    </a>
</dl>
<?php }?>