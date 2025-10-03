<?php
use app\assets\PcAsset;
use app\modules\doc\models\DocReal;
use app\common\components\SiteUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<?php if(!empty($recDocList)){?>
<div class="vmainbom mt20">
    <div class="hd1 flexbetwen">
        <div class="title flexstart"><h2>相关推荐</h2></div>
        <div class="more">
            <a href="<?php echo SiteUrl::docList();?>" target="_blank">更多<span class="iconfont icon-right-line"></span></a>
        </div>
    </div>
    <ul class="list">
        <?php foreach($recDocList as $recDoc){?>
        <li>
            <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" title="<?php echo $recDoc->title;?>" target="_blank">
                <div class="cover">
                    <?php if($recDoc->is_vip||$recDoc->vip_free||$recDoc->is_free){?>
                    <div class="viponly"><span class="layui-badge"><?php echo DocReal::getVipTit($recDoc->is_vip,$recDoc->vip_free,$recDoc->is_free,$recDoc->coin_price);?></span></div>
                    <?php }?>
                    <img class="pic " src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,320,362);?>" >
                    <img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($recDoc->ext);?>.png"/>
                </div>
                <strong class="title"><?php echo $recDoc->title;?></strong>
                <div class="itemdate flexbetwen">
                    <span><?php echo get_date($recDoc->create_time,'Y-m-d');?></span>
                    <span><i class="iconfont icon-liulan3"></i><?php echo DocReal::getDocView($recDoc->views);?></span>
                </div>
            </a>
        </li>
        <?php }?>
    </ul>
</div>
<?php }?>