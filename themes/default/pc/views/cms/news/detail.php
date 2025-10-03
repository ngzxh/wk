<?php
use yii\helpers\Url;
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
<div class="maincon1 contain viewcon cc">
    <div class="sift fl">
        <div class="vmain">
            <div class="leftcont mt20" id="boxleft">
                <div class="flexstart">
                    <h3 class="title"><?php echo $result['title'];?></h3>
                </div>
                <div class="ttag flexbetwen">
                    <div class="infos flexstart">
                        <span><em class="iconfont icon-wode3"></em><?php echo $result['user_name'];?></span>
                        <span><em class="iconfont icon-liulanjilu"></em><?php echo $result['views'];?></span>
                        <!--<span><em class="iconfont icon-dianzan9"></em>8020</span>-->
                    </div>
                    <div class="infos"><em class="iconfont icon-shijian9"></em><?php echo get_date($result['create_time'],'Y-m-d');?></div>
                </div>
                <div class="newsview">
                    <div class="decpt" style="display:none"><?php echo $result['description'];?></div>
                    <div class="conten"><?php echo $result['content'];?></div>
                    <div class="more_art" >
                        <?php if($preNews){?>
                        <a href="<?php echo SiteUrl::newsDetail($preNews['id']);?>">
                            <span>上一篇:</span><?php echo $preNews['title'];?>
                        </a>
                        <?php }?>
                        <?php if($nxtNews){?>
                        <a href="<?php echo SiteUrl::newsDetail($nxtNews['id']);?>">
                            <span>下一篇:</span><?php echo $nxtNews['title'];?>
                        </a>
                        <?php }?>
                        <div class="reading_on_phone">
                            <img src="<?php echo Url::to(['/ajax/qrcode','url'=>get_url()],true);?>" >
                            <p>手机扫码阅读</p>
                        </div>
                    </div>
                    <!--交互区-->
                    <div class="hline" id="det-bm"></div>
                </div>
            </div>
            <!--评论区-->
        </div>
    </div>
    <div class="auth fr">
        <div class="ketuij radius">
            <div class="rank_box p20">
                <div class="hd1 title flexbetwen">
                    <h3><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>1)))->createSearchCondition();?>" target="_blank">最新<?php echo  Yii::$app->controller->module->cmsconfig['news_contentname'];?></a></h3>
                    <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>1)))->createSearchCondition();?>" class="more" target="_blank">更多<i class="iconfont icon-right-line"></i></a>
                </div>
                <ul class="column mt10">
                    <?php if(is_array($newsList))foreach($newsList as $k=>$news){ ?>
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
                    <h3><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>2)))->createSearchCondition();?>" target="_blank">热门<?php echo  Yii::$app->controller->module->cmsconfig['news_contentname'];?></a></h3>
                    <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::newsList(),'conditions'=>array('sp'=>2)))->createSearchCondition();?>" class="more" target="_blank">更多<i class="iconfont icon-right-line"></i></a>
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
    </div>
</div>
<input id="visitrecord_script" type="hidden" value="<?php echo Url::to(['/ajax/visitrecord','table_name'=>Yii::$app->controller->shortTableName,'data_id'=>$result['id'],'cat_id'=>$result['cat_id'],'request_from'=>REQUEST_FROM],true);?>" >
<script src="<?php echo $pluginsUrl;?>/lazyload/lazyload.js"></script>
<script>
lazyload();
</script>