<?php
use app\common\components\SiteUrl;
use app\common\components\MultiSearchUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use yii\widgets\Breadcrumbs;
use yii\widgets\LinkPager;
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
        <div class="listp lists radius">
            <div class="doc">
                <div class="listtop">
                    <ul class="sort cc">
                        <li>
                            <a href="javascript:;"   style="border-bottom:none"><?php echo $cat_name?$cat_name:'全部';?><i class="iconfont icon-arrow-down"></i></a>
                            <div class="down_sub">
                                <div class="flexstart">
                                    <a href="<?php echo SiteUrl::newsList();?>">全部</a>
                                    <?php if(is_array($categoryList))foreach($categoryList as $cat){ ?>
                                    <a href="<?php echo $cat['url']?$cat['url']:SiteUrl::newsList($cat['cat_id']);?>"><?php echo $cat['cat_name'];?></a>
                                    <?php }?>
                                </div>
                            </div>
                        </li>
                        <?php if(is_array(Yii::$app->controller->filterConfig['sortConfig']))foreach(Yii::$app->controller->filterConfig['sortConfig'] as $k=>$v){ ?>
                            <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('c'=>$catId,'st'=>$k)))->createSearchCondition();?>" <?php if(in_array('st'.$k,$searchConditions)||(empty($st)&&$k==1)){?> class="active" <?php }?>><?php echo $v['title'];?></a></li>
                        <?php }?>
                    </ul>
                </div>
                <ul class="doc-list">
                    <?php if(is_array($resultList))foreach($resultList as $result){ ?>
                    <li>
                        <div class="listlt">
                            <a href="<?php echo SiteUrl::newsDetail($result['id']);?>" class="flexbetwen" title="<?php echo $result['title'];?>" target="_blank">
                                <div class="front cover">
                                    <img data-src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],270,198);?>" class="lazyload"  />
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
                    <!-- <a href="javascript:;" class="loadmore" onclick="getMore(this)" lastid="1657002000">查看更多<i class="iconfont icon-right-line"></i><i class="iconfont icon-right-line"></i></a> -->
                </ul>
                <div class="page">
                    <div class="count">
                        共<?php echo $pageCount;?>页/<?php echo $count;?>条
                    </div>
                    <?php  echo LinkPager::widget(['pagination' => $pages,'maxButtonCount' => 10,'options'=>['class'=>'paging'],'nextPageLabel' => '下一页','prevPageLabel' => '上一页',]);?>
                </div>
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
<script src="<?php echo $pluginsUrl;?>/lazyload/lazyload.js"></script>
<script>
lazyload();
</script>