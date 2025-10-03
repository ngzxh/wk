<?php
use app\assets\PcAsset;
use app\common\components\SiteUrl;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="guarantee hothtag radius">
    <div class="hd1 title flexbetwen">
        <h3><a href="javascript:;" >热门标签</a></h3>
        <!-- <a href="/html/docs/" class="more" target="_blank">更多<i class="iconfont icon-right-line"></i></a> -->
    </div>
    <div class="home_labels tagbox row">
        <?php if(is_array($tagList))foreach($tagList as $tag){ ?>
        <a href="<?php echo SiteUrl::tagLink($tag->pinyin);?>" target="_blank"><?php echo $tag->tag;?></a>
        <?php }?>
    </div>
</div>