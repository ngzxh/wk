<?php
use yii\helpers\Url;
use app\common\components\SiteUrl;
use app\common\components\MultiSearchUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
use app\modules\doc\models\DocReal;
use yii\widgets\Breadcrumbs;
use yii\widgets\LinkPager;
use app\common\helpers\Cookie;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
$showmode = Cookie::getCookie('collist-showmode')?Cookie::getCookie('collist-showmode'):'showwin';
$keywordName = MultiSearchUrl::getSelfInstance([])->keywordName;
?>
<?php $this->registerCssFile($assetsUrl.'/css/list.css');?>
<!-- 合集 -->
<div class="heji">
    <!-- 站点导航 -->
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
    <div class="wd12 hjcon1 radius flexbetwen astart">
        <div class="lfi">
            <img src="<?php echo Yii::$app->controller->makeThumb($doc->thumb,940,560);?>">
            <!--<i class="hjicon"></i>-->
        </div>
        <div class="lfr">
            <div class="title flexbetwen">
                <h3><?php echo $doc->title;?></h3>
                <div class="more"><?php echo get_date($doc->update_time,'Y.m.d');?>更新</div>
            </div>
            <p><?php echo $doc->description;?></p>
            <div class="botbtn flexbetwen">
                <div class="btnl">
                    <a href="javascript:;" class="buybtn downbtn">立即下载</a>
                    <span>共<?php echo $doc->doc_num;?>份</span>
                    <a href="javascript:;"  class="shegbtn1 dofavor favorself favoractive <?php if(Yii::$app->controller->checkFavor($doc::shortTableName(),$doc->id)){ ?> active <?php }?>"  data-table_name="<?php echo $doc::shortTableName();?>" data-id="<?php echo $doc->id;?>" data-tips="收藏"><i class="iconfont icon-tianjia1"></i><span class="favortxt" data-tip="收藏" style="margin: 0;"><?php echo Yii::$app->controller->checkFavor($doc::shortTableName(),$doc->id)?'已收藏':'收藏';?></span>
                </div>
                <?php if(Yii::$app->controller->module->posterconfig['on']){?>
                <a href="javascript:;" class="posterBtn doshare" data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>" data-type="doc" data-url="<?php echo $doc->doc_type==2?\app\common\components\SiteUrl::colDetail($doc->id):\app\common\components\SiteUrl::docDetail($doc->id);?>"><i class="iconfont icon-fenxiang3"></i>分享</a>
                <?php }else{ ?>
                 <a href="javascript:;" class="posterBtn" data-cmd="weixin"><i class="iconfont icon-fenxiang3"></i>分享</a>
                <?php }?>
            </div>
        </div>
    </div>
    <div class="Search_list wd126 flexbetwen">
        <div class="Search_name1">筛选</div>
        <div class="Search_sub flexstart">
            <div class="Search_more">
                <?php if(!in_array('vp',$conditionsTypes)){?><span class="Search_more_s">权限</span><?php }?>
                <?php if(is_array(Yii::$app->controller->docFilterConfig['vpConfig']))foreach(Yii::$app->controller->docFilterConfig['vpConfig'] as $k=>$v){
                    if(in_array('vp'.$k,$searchConditions)){
                 ?>
                 <span class="Search_more_s on"><?php echo $v;?></span>
                 <?php }}?>
                <i class="iconfont icon-arrow-down"></i>
                <div class="Search_more_list none">
                    <ul>
                        <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colDetail($doc->id),'filterTypes'=>array('vp')))->createSearchCondition();?>" >不限</a></li>
                        <?php if(is_array(Yii::$app->controller->docFilterConfig['vpConfig']))foreach(Yii::$app->controller->docFilterConfig['vpConfig'] as $k=>$v){?>
                            <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colDetail($doc->id),'conditions'=>array('vp'=>$k)))->createSearchCondition();?>"><?php echo $v;?></a></li>
                        <?php }?>
                    </ul>
                </div>
            </div>
            <div class="Search_more">
                <?php if(!in_array('sp',$conditionsTypes)){?><span class="Search_more_s">属性</span><?php }?>
                <?php if(is_array(Yii::$app->controller->docFilterConfig['spConfig']))foreach(Yii::$app->controller->docFilterConfig['spConfig'] as $k=>$v){
                    if(in_array('sp'.$k,$searchConditions)){
                 ?>
                  <span class="Search_more_s on"><?php echo $v;?></span>
                 <?php }}?>
                <i class="iconfont icon-arrow-down"></i>
                <div class="Search_more_list none">
                    <ul>
                        <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colDetail($doc->id),'filterTypes'=>array('sp')))->createSearchCondition();?>" >不限</a></li>
                        <?php if(is_array(Yii::$app->controller->docFilterConfig['spConfig']))foreach(Yii::$app->controller->docFilterConfig['spConfig'] as $k=>$v){?>
                        <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colDetail($doc->id),'conditions'=>array('sp'=>$k)))->createSearchCondition();?>"><?php echo $v;?></a></li>
                        <?php }?>
                    </ul>
                </div>
            </div>
            <div class="Search_more">
                <?php if(empty($st)){?><span class="Search_more_s">排序</span><?php }?>
                <?php if(is_array(Yii::$app->controller->docFilterConfig['sortConfig']))foreach(Yii::$app->controller->docFilterConfig['sortConfig'] as $k=>$v){
                    if(in_array('st'.$k,$searchConditions)){
                ?>
                    <span class="Search_more_s on"><?php echo $v['title'];?></span>
                <?php }}?>
                <i class="iconfont icon-arrow-down"></i>
                <div class="Search_more_list none">
                    <ul>
                        <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colDetail($doc->id),'filterTypes'=>array('st')))->createSearchCondition();?>" >不限</a></li>
                        <?php if(is_array(Yii::$app->controller->docFilterConfig['sortConfig']))foreach(Yii::$app->controller->docFilterConfig['sortConfig'] as $k=>$v){?>
                            <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colDetail($doc->id),'conditions'=>array('st'=>$k)))->createSearchCondition();?>" <?php if(in_array('st'.$k,$searchConditions)||(empty($st)&&$k==1)){?> class="on" <?php }?>><?php echo $v['title'];?></a></li>
                        <?php }?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="inputbox">
            <form  class="flexbetwen astart" method="GET" id="colsearchform">
                <input type="text" name="colkw" id="colkw" placeholder="输入关键词" value="<?php echo $kw;?>">
                <span class="iconfont icon-chazhao3" id="colsearchbtn"> </span>
            </form>
        </div>
    </div>

    <div class="hejilist wd126">
        <?php if(!empty($resultList)){?>
        <div class="listbtn flexbetwen">
            <a href="javascript:;" class="listbtnt iconfont icon-fenlei12 <?php echo $showmode=='showlist'?'on':'';?>" id="fenbtn"></a>
        </div>
        <div class="list1" id="list1" style="display:  <?php echo $showmode=='showlist'?'block':'none';?>;">
            <div class="swiper-container listswiper1">
                <div class="swiper-wrapper w">
                    <div class="swiper-slide d">
                        <div class="swiper-container2">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide list-group">
                                    <?php
                                    if(is_array($resultList))foreach($resultList as $result){
                                        $tagLinks  = DocReal::getTagLinks($result['tags'],3);
                                    ?>
                                    <div class="list-group-item">
                                        <a href="<?php echo SiteUrl::docDetail($result['id']);?>" title="<?php echo $result['title'];?>" target="_blank">
                                            <div class="tit" style="display:flex"><?php echo $result['title'];?><img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png"/>
                                            </div>
                                            <p><?php echo str_cut($result['description'],0,250);?></p>
                                            <div class="ttag flexbetwen">
                                                <div class="infos flexstart">
                                                    <span><em class="iconfont icon-shijian9"></em><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                                                    <span><em class="iconfont icon-liulanjilu"></em><?php echo DocReal::getDocView($result['views']);?></span>
                                                    <?php if(!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
                                                    <span><em class="iconfont icon-xiazai22"></em><?php echo DocReal::getDocDowns($result['downs']);?></span>
                                                    <?php }?>
                                                    <?php if(!Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                                                    <span><em class="iconfont icon-jinbi2"></em><?php echo DocReal::getShowPrice($result['coin_price']);?></span>
                                                    <?php }?>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <?php }?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="list2" id="list2" style="display: <?php echo $showmode=='showwin'?'block':'none';?>;margin-bottom:0">
            <div class="swiper-container listswiper2">
                <div class="swiper-wrapper w1">
                    <div class="swiper-slide d">
                        <div class="swiper-container6">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide list-group1">
                                    <?php if(is_array($resultList))foreach($resultList as $result){?>
                                    <div class="list-group-item">
                                        <a href="<?php echo SiteUrl::docDetail($result['id']);?>"  target="_blank">
                                            <div class="cover">
                                                <?php if(($result['is_vip']||$result['vip_free']||$result['is_free'])&&Yii::$app->controller->module->docconfig['vipicon']){?>
                                                <div class="viponly" ><span class="layui-badge"><?php echo DocReal::getVipTit($result['is_vip'],$result['vip_free'],$result['is_free'],$result['coin_price']);?></span></div>
                                                <?php }?>
                                                <img class="pic " src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],372,470);?>" >
                                                <div class="doc1"><img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png"/></div>
                                            </div>
                                            <strong class="title"><?php echo $result['title'];?></strong>
                                            <div class="itemdate flexbetwen">
                                                <span><i class="iconfont icon-shijian9"></i><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                                                <span><i class="iconfont icon-liulan3"></i><?php echo DocReal::getDocView($result['views']);?></span>
                                            </div>
                                        </a>
                                    </div>
                                    <?php }?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="list2" style="margin-top:0">
            <div class="page">
                <div class="count">
                    共<?php echo $pageCount;?>页/<?php echo $count;?>条
                </div>
                <?php  echo LinkPager::widget(['pagination' => $pages,'maxButtonCount' => 10,'options'=>['class'=>'paging'],'nextPageLabel' => '下一页','prevPageLabel' => '上一页',]);?>
            </div>
        </div>
        <?php }else{
            $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_listempty.php');$this->endContent();
        }

        ?>
    </div>
</div>
<?php $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_share.php'); ?><?php $this->endContent(); ?>
<?php echo \app\modules\doc\widget\DocdownWidget::widget(['docConfig'=>$docConfig]); ?>
<?php if((Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on'])){  echo \app\common\widget\ShareWidget::widget(); } ?>
<input id="visitrecord_script" type="hidden" value="<?php echo Url::to(['/ajax/visitrecord','table_name'=>$doc->shortTableName(),'data_id'=>$doc->id,'cat_id'=>$doc->cat_id,'request_from'=>REQUEST_FROM],true);?>" >
<script>
var docConfig =  JSON.parse('<?php echo json_encode($docConfig);?>');
var rechargeUrl = "<?php echo SiteUrl::coincharge(get_url());?>";
var vipUrl = "<?php echo SiteUrl::vip(get_url());?>";
var vipName = "<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>";
var showmode='<?php echo $showmode?$showmode:'showwin';?>';
var div1=document.getElementById("list1");
var div2=document.getElementById("list2");
$('.listbtnt').click(function(){
    if(showmode=='showwin'){
        div1.style.display="block";
        div2.style.display="none";
        $(this).addClass('on');
        showmode='showlist';
    }
    else{
        div2.style.display="block";
        div1.style.display="none";
        $(this).removeClass('on');
        showmode='showwin';
    }
    $.get(app_url+'ajax/setshowmode/',{showmode:showmode,pageflag:'collist-showmode'},function(result){})
});
$('.Search_more').hover(function(){
    $(this).find('.none').show();
},function(){
    //$(this).find('.Search_more_s').removeClass('on');
    $(this).find('.none').hide();
});

$('.Search_more_list li').click(function(){
    $(this).parents('.Search_more').find('.Search_more_s').addClass('on');
    $(this).parents('.Search_more').find('.Search_more_s').html($(this).text());
})

/*合辑搜索*/
$(document).on("click", "#colsearchbtn", function(){
    var baseUrl = '<?php echo SiteUrl::colDetail($doc->id);?>';
    var searchConditions = JSON.parse('<?php echo json_encode($searchConditions);?>');
    var keywordName = '<?php echo $keywordName;?>';
    var kw = $('#colkw').val();
    if(kw=='')
    {
        var conditions = [];
        $.each(searchConditions, function(key, val) {
            if(val.indexOf(keywordName)==-1)
            {
                conditions[conditions.length] = val;
            }
        });
        if(conditions.length>0)
        {
            var searchConditions = conditions.join('-')+'/';
            var url = baseUrl+searchConditions;
            window.location.href = url;
        }
        else
        {
            window.location.href = baseUrl;
        }

    }
    else
    {
        var conditions = [];
        $.each(searchConditions, function(key, val) {
            if(val.indexOf(keywordName)==-1)
            {
                conditions[conditions.length] = val;
            }
        });
        conditions[conditions.length] = keywordName+encodeURIComponent(kw);
        var searchConditions = conditions.join('-')+'/';
        var url = baseUrl+searchConditions;
        window.location.href = url;
    }

})
</script>
<script src="<?php echo $assetsUrl;?>/js/docdown.js"></script>

