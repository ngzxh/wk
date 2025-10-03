<?php
use app\common\components\SiteUrl;
use app\common\components\MultiSearchUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\modules\doc\models\DocReal;
use yii\widgets\Breadcrumbs;
use yii\widgets\LinkPager;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
?>
<?php $this->registerCssFile($assetsUrl.'/css/list.css');?>
<div class="searchmain">
    <div class="search flexcenter">
        <div class="main1">
            <div class="inputbox">
                <form  action="<?php echo SiteUrl::searchSwitch();?>" method="get"  id="cursearchform" >
                    <?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_searchmodels.php'); ?><?php $this->endContent(); ?>
                    <input  type="text" name="keywords"  placeholder="输入关键词" value="<?php echo $kw;?>" autocomplete="off" >
                    <span class="iconfont icon-chazhao3"  onclick="if($(this).siblings('input[name=keywords]').val()==''){message('请输入关键词');return;}$(this).parents('#cursearchform')[0].submit();"></span>
                </form>
            </div>
            <?php if(!empty($hotWords)){?>
            <div class="hot-words">
                <span>热门搜索:</span>
                <?php foreach($hotWords as $hotword){?>
                <span class="wt2"><a class="hotword" href="<?php echo SiteUrl::search($hotword['content_model_id'],$hotword['keyword']);?>"><?php echo $hotword['keyword'];?></a></span>
                <?php }?>
            </div>
            <?php }?>
        </div>
    </div>
</div>
<div class="searchbotm">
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
    <div class="sends wd126">
        标签<b>"<?php echo $kw;?>"</b>的相关结果, 共<b><?php echo $count;?></b>条
    </div>
    <div class="doctl wd126">
        <?php if(count($resultList)>0){?>
        <ul class="sort cc">
            <?php if(is_array($contentFilterConfig['sortConfig']))foreach($contentFilterConfig['sortConfig'] as $k=>$v){?>
              <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::tagLink($pinyin,$model_id),'conditions'=>array('st'=>$k)))->createSearchCondition();?>" <?php if(in_array('st'.$k,$searchConditions)||(empty($st)&&$k==1)){?> class="active" <?php }?>><?php echo $v['title'];?></a>
            <?php }?>
        </ul>
        <div class="hover_content">
            <ul class="hover_pane row mt10" style="display: block;">
                <ul class="doc-list">
                    <?php if(is_array($resultList))foreach($resultList as $result){?>
                    <li>
                        <div class="listlt">
                            <a href="<?php echo $result['doc_type']==2?SiteUrl::colDetail($result['id']):SiteUrl::docDetail($result['id']); ?>" class="flexbetwen" target="_blank">
                                <div class="flexstart">
                                    <div class="front cover">
                                        <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],200,240);?>">
                                        <img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png">
                                    </div>
                                    <div class="mane">
                                        <div class="doc-title flexstart">
                                            <span><?php echo $result['title'];?></span>
                                            <?php if($result['is_original']){?><div class="good-label yuan ml5 shrink">原创</div><?php }?>
                                            <?php if($result['is_elected']){?><div class="good-label ml5 shrink">精品</div><?php }?>
                                            <?php if(($result['is_vip']||$result['vip_free']||$result['is_free'])&&Yii::$app->controller->module->docconfig['vipicon']){?>
                                            <div class="good-label vip ml5 shrink"><?php echo DocReal::getVipTit($result['is_vip'],$result['vip_free'],$result['is_free'],$result['coin_price']);?></div>
                                            <?php }?>
                                        </div>
                                        <div class="intros"><?php echo $result['description'];?></div>
                                        <div class="infos flexstart">
                                            <span><em class="iconfont icon-shijian9"></em><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                                            <span><em class="iconfont icon-liulanjilu"></em><?php echo DocReal::getDocView($result['views']);?></span>
                                            <?php if(Yii::$app->controller->module->docconfig['hidedowns']){ if($result['filesize']){ ?>
                                            <span><em class="iconfont icon-flow-owner"></em><?php echo sizecount($result['filesize']);?></span>
                                            <?php }}else{ ?>
                                            <span><em class="iconfont icon-xiazai22"></em><?php echo DocReal::getDocDowns($result['downs']);?></span>
                                            <?php }?>
                                            <?php if($result['page_num']>0){?><span><em class="iconfont icon-zixunzhongxin"></em><?php echo DocReal::getShowPageNum($result['page_num'],$result['ext']);?></span><?php }?>
                                        </div>
                                    </div>
                                </div>
                                <?php if(!Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                                <div class="stars">
                                    <div class="free"><?php echo DocReal::getShowPrice($result['coin_price']);?></div>
                                    <div class="starss flexcenter">
                                        <?php for($i=1;$i<=intval($result['stars']);$i++){?>
                                        <i class="iconfont icon-alreadystar"></i>
                                        <?php }?>
                                    </div>
                                    <div class="fdec"><?php echo \app\modules\cms\models\Category::getTits($result['cat_id']);?></div>
                                </div>
                                <?php }?>
                            </a>
                        </div>
                    </li>
                    <?php }?>
                </ul>
                <div class="page">
                    <div class="count">
                        共<?php echo $pageCount;?>页/<?php echo $count;?>条
                    </div>
                    <?php  echo LinkPager::widget(['pagination' => $pages,'maxButtonCount' => 10,'options'=>['class'=>'paging'],'nextPageLabel' => '下一页','prevPageLabel' => '上一页',]);?>
                </div>
            </ul>
        </div>
        <?php }else{
            $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_listempty.php');$this->endContent();
        }?>
    </div>
</div>

