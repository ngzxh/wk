<?php
use yii\helpers\Html;
use app\common\components\SiteUrl;
use app\modules\doc\models\DocReal;
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
Yii::$app->controller->keywords = $keywords;
Yii::$app->controller->description = $description;
?>
<link rel="stylesheet" href="<?php echo $pluginsUrl;?>/swiper/swiper.min.css"/>
<div id="banner">
    <div class="search">
        <div class="logo"><a href="<?php echo SiteUrl::home();?>"><img src="<?php echo getFileUrl(Yii::$app->controller->module->imageconfig['waplogo']);?>"/></a></div>
        <div class="main1">
            <div class="inputbox">
                <form action="<?php echo SiteUrl::searchSwitch();?>" method="get"  id="searchform" >
                    <input type="hidden" name="model_id" value="<?php echo getSysconfigValue('default_search_model');?>">
                    <input  type="text" name="keywords" placeholder="输入关键词" autocomplete="off" >
                    <span class="iconfont icon-chazhao3" onclick="if($(this).siblings('input[name=keywords]').val()==''){message('请输入关键词');return;}$(this).parents('#searchform')[0].submit();" > </span>
                </form>
            </div>
        </div>
        <div class="txtdec flexaround">
            <span>今日新增<b><?php echo $predayNum;?></b></span>
            <span>已收录<b><?php echo $docnum;?></b></span>
        </div>
    </div>
    <div class="banner" >
        <div class="swiper-container bannerlist">
            <div class="swiper-wrapper">
                <?php if(is_array($bannerList))foreach($bannerList as $k=>$banner){?>
                <div class="swiper-slide banner-blue<?php echo ($k+1);?>"  style="<?php if($banner->bgcolor){ echo "background:".$banner->bgcolor;}?>">
                    <a href="<?php echo $banner->url?$banner->url:'javascript:;';?>">
                        <img data-src="<?php echo getFileUrl($banner->thumb);?>" class="swiper-lazy">
                        <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                    </a>
                </div>
                <?php }?>
            </div>
            <!-- Add Pagination -->
            <div class="swiper-pagination swiper-pagination-white"></div>
            <!-- Navigation -->
            <!-- <div class="swiper-button-next swiper-button-white"></div>
            <div class="swiper-button-prev swiper-button-white"></div> -->
        </div>
    </div>
</div>
<?php if(!empty(Yii::$app->controller->wapMenuList)){?>
<div class="middle-nav bgf" >
    <?php foreach(Yii::$app->controller->wapMenuList as $menu){?>
    <a href="<?php echo $menu['url']?$menu['url']:'javascript:;';?>">
        <span class="<?php echo $menu['iconfont'];?>"></span>
        <span><?php echo $menu['title'];?></span>
    </a>
    <?php }?>
</div>
<?php }?>
<?php if(!empty($adList)){?>
<div class="homebanner">
    <div class="banner" >
        <div class="swiper-container banad">
            <div class="swiper-wrapper">
                <?php foreach($adList as $ad){?>
                <div class="swiper-slide">
                    <a href="<?php echo $ad->url?$ad->url:'javascript:;';?>">
                        <img data-src="<?php echo getFileUrl($ad->thumb);?>" class="swiper-lazy">
                        <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                    </a>
                </div>
               <?php }?>
            </div>
            <!-- Add Pagination -->
            <div class="swiper-pagination swiper-pagination-white ban-page"></div>
        </div>
    </div>
</div>
<?php } ?>
<div class="list-container">
    <!-- 热推文档 -->
    <div class="tit flexaround bgf">
        <span class="hometab hometab-active hometab-first"><?php  $a = mbstringToArray(Yii::$app->controller->module->docconfig['docname'],CHARSET);echo $a[0].'&nbsp;&nbsp;'.$a[1]; ?></span>
        <span class="hometab"><?php  $b = mbstringToArray(Yii::$app->controller->module->docconfig['colname'],CHARSET);echo $b[0].'&nbsp;&nbsp;'.$b[1]; ?></span>
    </div>
    <div class="hometab-content">
        <div class="doclist-box2 bgf">
            <?php if(is_array($newDocList))foreach($newDocList as $newDoc){?>
            <dl class="clear">
                <a href="<?php echo SiteUrl::docDetail($newDoc->id);?>">
                    <div class="flt">
                        <img src="<?php echo Yii::$app->controller->makeThumb($newDoc->thumb,320,340);?>">
                        <div class="file-label"><img src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($newDoc->ext);?>.png"/" /></div>
                    </div>
                    <div class="rigt">
                        <h3 class="tit"><?php echo $newDoc->title;?></h3>
                        <p class="descp"><?php echo $newDoc->description;?></p>
                        <div class="other flexbetwen">
                            <div class="flexstart">
                                <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($newDoc->views);?></span>
                                <?php if(Yii::$app->controller->module->docconfig['hidedowns']){ if($newDoc->page_num||$newDoc->data->packfiles){ ?>
                                <span><i class="iconfont icon-flow-owner"></i><?php echo DocReal::getShowPageNum($newDoc->page_num,$newDoc->ext,string2array($newDoc->data->packfiles),'文件');?></span>
                                <?php }}else{ ?>
                                <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($newDoc->downs);?></span>
                                <?php } ?>
                            </div>
                            <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                            <span><i class="iconfont icon-shijian9"></i><?php echo get_date($newDoc->create_time,'Y-m-d');?></span>
                            <?php }else{ ?>
                            <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($newDoc->coin_price);?></span>
                            <?php }?>
                        </div>
                    </div>
                </a>
            </dl>
            <?php }?>
        </div>
        <a href="<?php echo SiteUrl::docList();?>">
            <button class="listmore-btn" >查看更多<i class="iconfont icon-right-line"></i></button>
        </a>
    </div>
    <div class="hometab-content" style="display:none">
        <ul  class="collist-box bgf">
            <?php if(is_array($newColList))foreach($newColList as $newCol){?>
            <a href="<?php echo SiteUrl::colDetail($newCol->id);?>" >
                <li class="item">
                    <div class="item-left">
                        <img src="<?php echo Yii::$app->controller->makeThumb($newCol->thumb,354,254);?>">
                    </div>
                    <div class="item-right">
                        <div class="tit"><?php echo $newCol->title;?></div>
                        <p class="descp"><?php echo $newCol->description;?></p>
                        <div class="other flexbetwen">
                            <div class="flexstart">
                                <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($newCol->views);?></span>
                                <?php if(!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
                                <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($newCol->downs);?></span>
                                <?php }else{ ?>
                                <span><i class="iconfont icon-doc-line"></i><?php echo $newCol->doc_num;?>篇</span>
                                <?php }?>
                            </div>
                            <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                            <span><i class="iconfont icon-shijian9"></i><?php echo get_date($newCol->create_time,'Y-m-d');?></span>
                            <?php }else{ ?>
                            <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($newCol->coin_price);?></span>
                            <?php }?>
                        </div>
                    </div>
                </li>
            </a>
            <?php }?>
        </ul>
        <a href="<?php echo SiteUrl::colList();?>">
            <button class="listmore-btn" >查看更多<i class="iconfont icon-right-line"></i></button>
        </a>
    </div>
</div>

<div style="height: 1.3rem;"></div>
<script src="<?php echo $pluginsUrl;?>/swiper/swiper.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/lazyload/lazyload.min.js"></script>
<script>
var banSwiper = new Swiper('.bannerlist', {
    nextButton: '.swiper-button-next',
    prevButton: '.swiper-button-prev',
    pagination: '.swiper-pagination',
    // autoplay:2500,
    paginationClickable: true,
    // Disable preloading of all images
    preloadImages: false,
    loop: true,
    // Enable lazy loading
    lazyLoading: true
});
var banadSwiper = new Swiper('.banad', {
    pagination: '.ban-page',
    // autoplay:2500,
    paginationClickable: true,
    // Disable preloading of all images
    preloadImages: false,
    loop: true,
    // Enable lazy loading
    lazyLoading: true
});

$(".hometab").click(function(){
    var index = $(this).index();
    $(".hometab").removeClass("hometab-active").eq(index).addClass("hometab-active");
    $(".hometab-content").hide().eq(index).show();
});

</script>