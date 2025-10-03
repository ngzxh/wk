<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
?>
<link rel="stylesheet" href="<?php echo $pluginsUrl;?>/swiper/swiper.min.css"/>
<div class="zixun">
    <div id="banner">
        <div class="banner" >
            <div class="swiper-container bannerlist">
                <div class="swiper-wrapper">
                    <?php if(is_array($bannerList))foreach($bannerList as $k=>$ad){ ?>
                    <div class="swiper-slide banner-blue<?php echo $k+1;?>">
                        <a href="<?php echo $ad->url?$ad->url:'javascript:;';?>" >
                            <img data-src="<?php echo getFileUrl($ad->thumb);?>" class="swiper-lazy">
                            <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                            <div class="desp" style="display:none"><?php echo $ad->title;?></div>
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

    <div class="thed">
        <div class="swiper bannerlist2">
            <div class="swiper-wrapper">
                <div class="swiper-slide tagg <?php if(!$catId){ ?> active <?php }?>">
                    <a href="<?php echo SiteUrl::newsList();?>">全部</a>
                 </div>
                <?php if(is_array($categoryList))foreach($categoryList as $cat){ ?>
                <div class="swiper-slide tagg <?php if($cat['cat_id']==$catId){ ?> active <?php }?>">
                    <a href="<?php echo SiteUrl::newsList($cat['cat_id']);?>"><?php echo $cat['cat_name'];?></a>
                </div>
                <?php } ?>
            </div>
            <!-- <div class="swiper-button-next b2next swiper-button-white"></div>
            <div class="swiper-button-prev b2prev swiper-button-white"></div> -->
        </div>
    </div>

    <div class="list-container">
        <!-- 热推文档 -->
        <div class="hometab-content">
            <div class="doclist-box2 bgf" id="content_list">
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
            </div>
            <?php
            if($pageCount>1)
            {
                echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
            }
            ?>
        </div>
    </div>
    <div style="height: 1rem;"></div>
</div>
<script src="<?php echo $pluginsUrl;?>/swiper/swiper.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/lazyload/lazyload.js"></script>
<script>
var banSwiper = new Swiper('.bannerlist', {
    nextButton: '.swiper-button-next',
    prevButton: '.swiper-button-prev',
    pagination: '.swiper-pagination',
    autoplay:2500,
    paginationClickable: true,
    // Disable preloading of all images
    preloadImages: false,
    loop: true,
    // Enable lazy loading
    lazyLoading: true
});
var bSwiper = new Swiper('.bannerlist2', {
    nextButton: '.b2next',
    prevButton: '.b2prev',
    pagination: '.b2page',
    spaceBetween: 15,
    //loop: true,
    slidesPerView: 'auto',
    loopedSlides: 4,
    // grabCursor: true,
    paginationClickable: true,
    preloadImages: false,
    //loop: true,
    // Enable lazy loading
    // lazyLoading: true
});
</script>