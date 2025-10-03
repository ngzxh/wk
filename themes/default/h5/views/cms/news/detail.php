<?php
use yii\helpers\Url;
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
<div  class="views zixv">
    <div class="innertop pd2">
        <span class="iconfont icon-left-line" id="goback" onclick="window.history.back(-1);"></span>
        <h2 class="title"><?php echo  Yii::$app->controller->module->cmsconfig['news_contentname'];?>详情</h2>
        <a class="gotosearch" href="<?php echo SiteUrl::search(Yii::$app->controller->module->cmsconfig['news_model_id']);?>">
            <span class="iconfont icon-chazhao6">
                <i></i>
            </span>
        </a>
    </div>
    <div style="height: .9rem;"></div>
    <div class="viewcon bgf">
        <div class="doc-detail com-width">
            <h3 class="tits flexstart astart pd2"><?php echo $result['title'];?></h3>
            <div class="ttag flexbetwen pd2">
                <div class="infos flexstart">
                    <span><em class="iconfont icon-wode3"></em><?php echo $result['user_name'];?></span>
                    <span><em class="iconfont icon-liulanjilu"></em><?php echo $result['views'];?></span>
                    <!-- <span><em class="iconfont icon-dianzan15"></em>8020</span>
                   <span><em class="iconfont icon-shijian9"></em>2022-07-10</span>
                   <span><em class="iconfont icon-flow-owner"></em>46 KB</span>
                   <span><em class="iconfont icon-zixunzhongxin"></em>8 页</span>
                   <span><em class="iconfont icon-wodetiezi1"></em>约7.11千字</span>
                   <span><em class="iconfont icon-jinbi2"></em><b>5</b>币</span> -->
                </div>
                <div class="infos"><em class="iconfont icon-shijian9"></em><?php echo get_date($result['create_time'],'Y-m-d');?></div>
                <!-- <a href="javascript:;" class="jubaobtn"><i></i>举报</a> -->
            </div>
            <div class="zixcont"><?php echo $result['content'];?></div>
        </div>
    </div>
    <?php if(!empty($hotList)){ ?>
    <div class="list-container">
        <div class="hometab-content">
            <div class="doclist-box2 bgf">
                <div class="hd1 flexbetwen">
                    <div class="title flexstart"><h2>相关<?php echo  Yii::$app->controller->module->cmsconfig['news_contentname'];?></h2></div>
                </div>
                <?php if(is_array($hotList))foreach($hotList as $k=>$news){ ?>
                <dl class="clear">
                    <a href="<?php echo SiteUrl::newsDetail($news['id']);?>">
                        <div class="flt">
                            <img src="<?php echo Yii::$app->controller->makeThumb($news['thumb'],220,170);?>">
                        </div>
                        <div class="rigt">
                            <h3 class="tit"><?php echo $news['title'];?></h3>
                            <p class="descp"><?php echo $news['description'];?></p>
                            <div class="other flexbetwen">
                                <div class="flexstart">
                                    <span><i class="iconfont icon-liulanjilu"></i><?php echo $news['views'];?></span>
                                   <!-- <span><i class="iconfont icon-dianzan15"></i>0</span>-->
                                </div>
                                <span><i class="iconfont icon-shijian9"></i><?php echo get_date($news['create_time'],'Y-m-d');?></span>
                            </div>
                        </div>
                    </a>
                </dl>
                <?php }?>
            </div>
        </div>
    </div>
    <?php }?>
</div>
<input id="visitrecord_script" type="hidden" value="<?php echo Url::to(['/ajax/visitrecord','table_name'=>Yii::$app->controller->shortTableName,'data_id'=>$result['id'],'cat_id'=>$result['cat_id'],'request_from'=>REQUEST_FROM],true);?>" >