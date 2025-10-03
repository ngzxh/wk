<?php
use app\assets\PcAsset;
use app\common\components\SiteUrl;
use app\modules\doc\models\DocReal;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<?php if(Yii::$app->controller->module->docconfig['simplerel']){ ?>
<div class="ketuij radius guarantee">
    <div class="hd1 title flexbetwen">
        <h3>相关内容</h3>
        <div class="more">
            <a href="<?php echo SiteUrl::docList($doc->cat_id);?>"  target="_blank">更多<i class="iconfont icon-right-line"></i></a>
        </div>
    </div>
    <div class="rank_box p20">
        <ul class="column mt10">
            <?php if(is_array($recDocList))foreach($recDocList as $k=>$recDoc){?>
                <li>
                    <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank" title="<?php echo $recDoc->title;?>"  class="list_txt row acenter" >
                        <span class="num num<?php echo ($k+1);?>"><?php echo ($k+1);?></span>
                        <p class="ml5"><?php echo str_cut($recDoc->title,0,16);?></p>
                        <img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($recDoc->ext);?>.png"/>
                        <?php if($recDoc->is_elected){?><div class="good-label ml5 shrink">精品</div><?php }?>
                    </a>
                </li>
            <?php }?>
        </ul>
    </div>
</div>
<?php }else{ ?>
<div class="guarantee">
    <div class="hd1 title flexbetwen">
        <h3>相关内容</h3>
        <div class="more">
            <a href="<?php echo SiteUrl::docList($doc->cat_id);?>"  target="_blank">更多<i class="iconfont icon-right-line"></i></a>
        </div>
    </div>
    <div class="guanliancon">
        <div class="bd">
            <ul class="hotlist guanlian">
                <?php foreach($recDocList as $recDoc){?>
                <li>
                    <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" class="flexbetwen" title="<?php echo $recDoc->title;?>" target="_blank">
                        <div class="cover">
                            <img class="pic" src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,320,362);?>">
                        </div>
                        <div class="gldec column">
                            <p class="titl"><?php echo $recDoc->title;?></p>
                            <p>分类：<?php echo DocReal::getTopCatName($recDoc->root_cat_id);?></p>
                            <p>时间：<?php echo get_date($recDoc->create_time,'Y-m-d');?></p>
                            <p>标签：<?php echo DocReal::getFirstTag($recDoc->tags);?></p>
                            <p>格式：<?php echo $recDoc->ext?DocReal::getExt($recDoc->ext):DocReal::typeOptions($recDoc->doc_type);?></p>
                            <?php  if(Yii::$app->controller->module->docconfig['hidecoin']){ if($recDoc->filesize) { ?>
                            <p>大小：<?php echo sizecount($recDoc->filesize);?></p>
                            <?php } }else{ ?>
                            <p>价格：<?php echo DocReal::getColorShowPrice($recDoc->coin_price);?></p>
                            <?php }?>
                        </div>
                    </a>
                </li>
                <?php }?>
            </ul>
        </div>
    </div>
</div>
<?php } ?>