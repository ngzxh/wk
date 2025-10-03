<?php
use app\common\components\SiteUrl;
use app\common\components\MultiSearchUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use yii\widgets\Breadcrumbs;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
?>
<?php $this->registerCssFile($assetsUrl.'/css/list.css');?>
<link rel="stylesheet" href="<?php echo $pluginsUrl;?>/swiper/swiper.min.css"/>
<!-- zhandian -->
<div class="wd12 areafod flexstart">
    <?php
        echo Breadcrumbs::widget([
        'links' => isset(Yii::$app->controller->breadcrumbs) ?Yii::$app->controller->breadcrumbs:[],
        //面包屑显示的模板
        'itemTemplate' => "{link}",
        'options'=>['class'=>'layui-breadcrumb commonbread','style'=>'visibility: visible;','lay-separator'=>' <span class="iconfont icon-right-line"></span>']
    ]);
    ?>
</div>
<!-- news -->
<div class="newsindex wd12 flexbetwen astart">
    <div class="lef w890">
        <div class="banner" >
            <div class="swiper-container bannerlist1">
                <div class="swiper-wrapper">
                    <?php if(is_array($bannerList))foreach($bannerList as $ad){ ?>
                    <div class="swiper-slide">
                        <a href="<?php echo $ad->url?$ad->url:'javascript:;';?>" target="<?php echo $ad->url?'_blank':'_self';?>">
                            <img data-src="<?php echo getFileUrl($ad->thumb);?>" class="swiper-lazy">
                            <div class="desp" style="display:none"><?php echo $ad->title;?></div>
                            <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                        </a>
                    </div>
                    <?php }?>
                </div>
                <!-- Add Pagination -->
                <div class="swiper-pagination b1page swiper-pagination-white"></div>
                <!-- Navigation -->
                <div class="swiper-button-next b1next swiper-button-white"></div>
                <div class="swiper-button-prev b1prev swiper-button-white"></div>
            </div>
        </div>
        <div class="banner2 radius" >
            <div class="w830">
                <div class="swiper bannerlist2" style=" width: 790px;margin: 0 auto;overflow: hidden;">
                    <div class="swiper-wrapper">
                        <?php if(is_array($picList))foreach($picList as $ad){ ?>
                        <div class="swiper-slide">
                            <a href="<?php echo $ad->url?$ad->url:'javascript:;';?>" target="<?php echo $ad->url?'_blank':'_self';?>">
                                <img data-src="<?php echo getFileUrl($ad->thumb);?>" class="swiper-lazy lazyload">
                                <div class="desp" style="display:none"><?php echo $ad->title;?></div>
                            </a>
                        </div>
                        <?php }?>
                    </div>
                    <div class="swiper-button-next b2next swiper-button-white"></div>
                    <div class="swiper-button-prev b2prev swiper-button-white"></div>
                </div>
            </div>
        </div>
        <div class="listp radius">
            <div class="doc">
                <div class="listtop">
                    <ul class="sort cc">
                        <a href="javascript:;"  class="active">最新</a>
                        <?php if(is_array($categoryList))foreach(array_slice($categoryList,0,8) as $cat){ ?>
                        <a href="<?php echo $cat['url']?$cat['url']:SiteUrl::newsList($cat['cat_id']);?>" target="_blank" ><?php echo $cat['cat_name'];?></a>
                        <?php } ?>
                    </ul>
                    <div class="downs">
                        <i class="iconfont icon-xiala-yuan-tianchong"></i>
                        <div class="down_sub none">
                            <div class="flexstart">
                                <?php if(is_array($categoryList))foreach($categoryList as $cat){ ?>
                                <a href="<?php echo $cat['url']?$cat['url']:SiteUrl::newsList($cat['cat_id']);?>" target="_blank" ><?php echo $cat['cat_name'];?></a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <ul class="doc-list">
                    <?php if(is_array($resultList))foreach($resultList as $result){ ?>
                    <li>
                        <div class="listlt">
                            <a href="<?php echo SiteUrl::newsDetail($result['id']);?>" class="flexbetwen" title="<?php echo $result['title'];?>" target="_blank">
                                <div class="front cover">
                                    <img data-src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],270,198);?>"  alt="<?php echo $result['title'];?>" class="lazyload" />
                                </div>
                                <div class="mane">
                                    <div class="doc-title"><?php echo $result['title'];?></div>
                                    <div class="intros"><?php echo $result['description'];?></div>
                                    <div class="infos flexstart">
                                        <span><em class="iconfont icon-wode3"></em><?php echo $result['user_name'];?></span>
                                        <span><em class="iconfont icon-shijian9"></em><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                                        <span><em class="iconfont icon-liulanjilu"></em><?php echo $result['views'];?></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </li>
                    <?php }?>
                    <a href="<?php echo SiteUrl::newsList();?>" class="loadmore" >查看更多<i class="iconfont icon-right-line"></i><i class="iconfont icon-right-line"></i></a>
                </ul>
            </div>
        </div>
    </div>
    <div class="ref w355">
        <div class="ketuij radius">
            <div class="rank_box p20">
                <div class="hd1 title flexbetwen">
                    <h3><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>2)))->createSearchCondition();?>" target="_blank">热门<?php echo  Yii::$app->controller->module->cmsconfig['news_contentname'];?></a></h3>
                    <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>2)))->createSearchCondition();?>"  target="_blank"  class="more">更多<i class="iconfont icon-right-line"></i></a>
                </div>
                <ul class="column mt10">
                    <?php if(is_array($hotList))foreach($hotList as $k=>$news){ ?>
                    <li>
                        <a href="<?php echo SiteUrl::newsDetail($news['id']);?>" target="_blank" class="list_txt row acenter" title="<?php echo $news['title'];?>">
                            <span class="num num<?php echo $k+1;?>"><?php echo $k+1;?></span>
                            <p class="ml5"><?php echo $news['title'];?></p>
                        </a>
                    </li>
                    <?php }?>
                </ul>
            </div>
        </div>
        <div class="ketuij w24 radius">
            <div class="rank_box p20">
                <div class="hd1 title flexbetwen">
                    <h3><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>3)))->createSearchCondition();?>" target="_blank">推荐<?php echo  Yii::$app->controller->module->cmsconfig['news_contentname'];?></a></h3>
                    <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>3)))->createSearchCondition();?>"  target="_blank" class="more" >更多<i class="iconfont icon-right-line"></i></a>
                </div>
                <ul class="column mt10">
                    <?php if(is_array($recommendList))foreach($recommendList as $k=>$news){ ?>
                    <li>
                        <a href="<?php echo SiteUrl::newsDetail($news['id']);?>" target="_blank" class="list_txt row acenter" title="<?php echo $news['title'];?>">
                            <span class="num num<?php echo $k+1;?>"><?php echo $k+1;?></span>
                            <p class="ml5"><?php echo $news['title'];?></p>
                        </a>
                    </li>
                    <?php }?>
                </ul>
            </div>
        </div>
        <?php if(is_array($rightPicList))foreach($rightPicList as $ad) { ?>
        <a href="<?php echo $ad->url?$ad->url:'javascript:;';?>" target="<?php echo $ad->url?'_blank':'_self';?>">
            <div class="refad">
                <img  class="lazyload" data-src="<?php echo getFileUrl($ad->thumb);?>" />
            </div>
        </a>
        <?php }?>
    </div>
</div>
<script src="<?php echo $pluginsUrl;?>/swiper/swiper.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/lazyload/lazyload.js"></script>
<script>
    var banSwiper = new Swiper('.bannerlist1', {
        nextButton: '.b1next',
        prevButton: '.b1prev',
        pagination: '.b1page',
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
        loop: true,
        slidesPerView: 'auto',
        loopedSlides: 5,
        // grabCursor: true,
        paginationClickable: true,
        preloadImages: false,
        loop: true,
        // Enable lazy loading
        lazyLoading: true,

    });
    lazyload();
</script>