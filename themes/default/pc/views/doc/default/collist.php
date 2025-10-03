<?php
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
//$this->registerMetaTag(['name' => 'keywords', 'content' => $metaInfo[1]], 'keywords');
//$this->registerMetaTag(['name' => 'description', 'content' => $metaInfo[2]], 'description');
//$this->registerMetaTag(['name' => 'searchtitle', 'content' => $metaInfo[1]], 'searchtitle');
$keywordName = MultiSearchUrl::getSelfInstance([])->keywordName;
$showmode = Cookie::getCookie('collist-showmode')?Cookie::getCookie('collist-showmode'):'showwin';
?>
<?php $this->registerCssFile($assetsUrl.'/css/list.css');?>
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
<!-- 合集 -->
<div class="heji ztheji">
    <div class="Search_list wd126">
        <div class="listmain">
            <div class="listr">
                <div class="scate">
                    <div class="introduce">
                        <div class="selector" style="padding:0;">
                            <dl class="s-hangye" style="margin-bottom: 15px;">
                                <h5>栏目</h5>
                                <span>
                                    <a href="<?php echo SiteUrl::colList();?>" class="cur">全部</a>
                                </span>
                                <div id="f1">
                                    <?php
                                        if(is_array($topCatList))foreach(array_slice($topCatList,0,10) as $topCat){
                                    ?>
                                    <dd class="f1">
                                        <a href="javascript: void(0);"  <?php if(in_array($topCat['cat_id'],$parentCatIds)||$catId==$topCat['cat_id']){?> class="cur"   <?php } ?>><?php echo $topCat['cat_name'];?></a>
                                    </dd>
                                    <?php }?>
                                </div>
                                <ul class="hangye1" style="display: none;"><li></li></ul>
                                <?php if(count($topCatList)>10){?>
                                <div id="f2">
                                    <?php
                                    if(is_array($topCatList))foreach(array_slice($topCatList,10,10) as $topCat){?>
                                    <dd class="f1">
                                        <a href="javascript: void(0);" <?php if(in_array($topCat['cat_id'],$parentCatIds)||$catId==$topCat['cat_id']){?> class="cur"   <?php } ?> ><?php echo $topCat['cat_name'];?></a>
                                    </dd>
                                    <?php }?>
                                </div>
                                <ul class="hangye2" style="display: none;"><li></li></ul>
                                <?php }?>
                                <?php if(count($topCatList)>20){?>
                                    <div id="f3">
                                        <?php
                                        if(is_array($topCatList))foreach(array_slice($topCatList,20,10) as $topCat){?>
                                            <dd class="f1">
                                                <a href="javascript: void(0);" <?php if(in_array($topCat['cat_id'],$parentCatIds)||$catId==$topCat['cat_id']){?> class="cur"   <?php } ?> ><?php echo $topCat['cat_name'];?></a>
                                            </dd>
                                        <?php }?>
                                    </div>
                                    <ul class="hangye3" style="display: none;"><li></li></ul>
                                <?php }?>
                                <ul class="hangye" style="display: none;">
                                    <?php if(is_array($topCatList))foreach($topCatList as $topCat){ ?>
                                    <li>
                                        <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$topCat['cat_id']),'filterAll'=>true))->createSearchCondition();?>" <?php if($catId==$topCat['cat_id']){?> class="active"   <?php } ?>>全部</a>
                                        <?php
                                            if(is_array($categoryList))foreach($categoryList as $catUnit){
                                                if($catUnit['parent_id']==$topCat['cat_id']){
                                        ?>
                                        <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catUnit['cat_id']),'filterAll'=>true))->createSearchCondition();?>" <?php if($catId==$catUnit['cat_id']){?> class="active"   <?php } ?>><?php echo $catUnit['cat_name'];?></a>
                                        <?php }} ?>
                                    </li>
                                    <?php }?>
                                </ul>
                            </dl>
                            <?php if(is_array($extConfigList))foreach($extConfigList as $extConfig){
                                    if(empty($extConfig['options']))continue;
                             ?>
                                <div class="Search_jobs_form_list search_more cc">
                                    <div class="Search_jobs_name"><?php echo $extConfig['title'];?></div>
                                    <div class="Search_jobs_sub">
                                        <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array($extConfig['key'])))->createSearchCondition();?>" class="Search_jobs_sub_a  <?php if(!in_array($extConfig['key'],$conditionsTypes)){ ?> Search_jobs_sub_cur <?php }?> ">全部</a>
                                        <?php if(is_array($extConfig['options']))foreach($extConfig['options'] as $k=>$v){?>
                                            <span>
                                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId,$extConfig['key']=>$k)))->createSearchCondition(); ?>" class="Search_jobs_sub_a <?php if(in_array($extConfig['key'].$k,$searchConditions)){?> Search_jobs_sub_cur <?php }?>"><?php echo $v;?></a>
                                            </span>
                                        <?php }?>
                                    </div>
                                </div>
                            <?php }?>
                            <div class="items flexbetwen">
                                <div class="Search_name" style="padding-left:0;width:50px;">筛选</div>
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
                                                <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('vp')))->createSearchCondition();?>" >不限</a></li>
                                                <?php if(is_array(Yii::$app->controller->docFilterConfig['vpConfig']))foreach(Yii::$app->controller->docFilterConfig['vpConfig'] as $k=>$v){?>
                                                    <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId,'vp'=>$k)))->createSearchCondition();?>"><?php echo $v;?></a></li>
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
                                                <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('sp')))->createSearchCondition();?>" >不限</a></li>
                                                <?php if(is_array(Yii::$app->controller->docFilterConfig['spConfig']))foreach(Yii::$app->controller->docFilterConfig['spConfig'] as $k=>$v){?>
                                                    <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId,'sp'=>$k)))->createSearchCondition();?>"><?php echo $v;?></a></li>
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
                                                <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('st')))->createSearchCondition();?>" >不限</a></li>
                                                <?php if(is_array(Yii::$app->controller->docFilterConfig['sortConfig']))foreach(Yii::$app->controller->docFilterConfig['sortConfig'] as $k=>$v){?>
                                                    <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId,'st'=>$k)))->createSearchCondition();?>" <?php if(in_array('st'.$k,$searchConditions)||(empty($st)&&$k==1)){?> class="on" <?php }?>><?php echo $v['title'];?></a></li>
                                                <?php }?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="inputbox">
                                    <form  class="flexbetwen astart" method="GET" id="colsearchform">
                                        <input type="text" name="colkw" id="colkw" value="<?php echo $kw;?>" placeholder="输入关键词">
                                        <span class="iconfont icon-chazhao3" id="colsearchbtn"></span>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hejilist wd126">
        <?php if(!empty($resultList)){?>
        <div class="listbtn flexbetwen">
            <a href="javascript:;" class="listbtnt iconfont icon-fenlei12 <?php echo $showmode=='showlist'?'on':'';?>"  id="fenbtn"></a>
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
                                    <div class="lefimg flexstart">
                                        <a href="<?php echo SiteUrl::colDetail($result['id']);?>" title="<?php echo $result['title']?>" class="texv" target="_blank">
                                            <img  src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],340,230);?>" />
                                        </a>
                                        <div class="texb">
                                            <a href="<?php echo SiteUrl::colDetail($result['id']);?>"  title="<?php echo $result['title']?>" target="_blank">
                                                <div class="tit"><?php echo $result['title']?></div>
                                                <p><?php echo $result['description']?></p>
                                            </a>
                                            <div class="ttag flexbetwen">
                                                <div class="infos flexstart">
                                                    <span><em class="iconfont icon-liulanjilu"></em><?php echo DocReal::getDocView($result['views']);?></span>
                                                    <?php if(!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
                                                    <span><em class="iconfont icon-xiazai22"></em><?php echo DocReal::getDocDowns($result['downs']);?></span>
                                                    <?php }?>
                                                    <span><em class="iconfont icon-shijian9"></em><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                                                    <span><em class="iconfont icon-zixunzhongxin"></em>共 <?php echo $result['doc_num'];?> 份</span>
                                                    <?php if(is_array($tagLinks))foreach($tagLinks as $tagLink){?>
                                                    <a href="<?php echo $tagLink['link'];?>" class="linkt" target="_blank">#<?php echo $tagLink['title'];?></a>
                                                    <?php }?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="rigmp flexbetwen"   <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ ?>  style="width:auto !important;"  <?php } ?>>
                                        <a href="javascript:;"  class="fav dofavor" data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $result['id'];?>" data-tips="收藏"><i class="iconfont icon-alreadystar <?php if(Yii::$app->controller->checkFavor(DocReal::shortTableName(),$result['id'])){ ?> active <?php }?> favoricon"></i></a>
                                        <?php if(!Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                                        <div class="txtd"><?php echo DocReal::getShowPrice($result['coin_price']);?></div>
                                        <?php }?>
                                    </div>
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
                            <div class="swiper-slide list-group1 listtip">
                                <?php
                                    if(is_array($resultList))foreach($resultList as $result){
                                ?>
                                <div class="list-group-item">
                                    <a class="cover" href="<?php echo SiteUrl::colDetail($result['id']);?>"  title="<?php echo $result['title']?>" target="_blank">
                                        <?php if(($result['is_vip']||$result['vip_free']||$result['is_free'])&&Yii::$app->controller->module->docconfig['vipicon']){?>
                                            <div class="viponly" ><span class="layui-badge"><?php echo DocReal::getVipTit($result['is_vip'],$result['vip_free'],$result['is_free'],$result['coin_price']);?></span></div>
                                        <?php }?>
                                        <img class="pic" src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],470,300);?>">
                                    </a>
                                    <a class="title" href="<?php echo SiteUrl::colDetail($result['id']);?>" title="<?php echo $result['title']?>" target="_blank"><?php echo $result['title']?></a>
                                    <div class="itemdate flexbetwen">
                                        <div class="pric flexstart">
                                            <?php if(!Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                                            <span class="pce"><?php echo DocReal::getShowPrice($result['coin_price']);?></span>
                                            <?php }?>
                                            <span>共 <?php echo $result['doc_num'];?> 份</span>
                                        </div>
                                        <a href="javascript:;"  class="fav flexstart dofavor" data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $result['id'];?>"  data-tips="收藏"><i class="iconfont icon-alreadystar <?php if(Yii::$app->controller->checkFavor(DocReal::shortTableName(),$result['id'])){ ?> active <?php }?> favoricon"></i></a>
                                    </div>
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
    </div>
    <?php }else{
        $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_listempty.php');$this->endContent();
     }?>
</div>
<script>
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
$(function(){
    //从第5条开始隐藏后面的li，最后一个li除外
    //var $category=$(".Box ul li:gt(5):not(:last)");
    var $category=$('.Box').find('li:gt(10)');
    $category.hide();
    //点击show all时执行全部显示操作，并把文本改为show some,并高亮推荐的li
    var $toggleBtn=$(".showmore");
    $toggleBtn.click(function(){

        if($category.is(":visible")){
            // $category.hide();
            $(this).parents('.Box').find('li:gt(10)').hide();
            $(this).parents('.Box').find(".showmore span").text("展开");
            // $("ul li").filter(":contains('bb'),:contains('cc'),:contains('dd')").removeClass("promoted");
        }else{
            //$category.show();
            $(this).parents('.Box').find('li:gt(10)').show();
            $(this).parents('.Box').find(".showmore span").text("收起");
            // $("ul li").filter(":contains('bb'),:contains('cc'),:contains('dd')").addClass("promoted");

        }
        return false;   //超链接不跳转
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

    /*栏目切换*/
    if ($(".selector").length){
        $(".s-hangye dd").each(function (index) {
            for (var i = 0; i < 10; i++) {
                if (i == index) {
                    $(this).addClass("f1");
                    $(this).find("a").click(function () {
                        $(".s-hangye span a").removeClass("cur");
                        $(".s-hangye dd a").removeClass("cur").eq(index).addClass("cur");
                        var html = $(".hangye li").eq(index).html();
                        $(".s-hangye ul").hide();
                        $(".hangye1").show();
                        $(".hangye1 li").html(html)
                    });
                }
            }
            for (var i = 10; i < 20; i++) {
                if (i == index) {
                    $(this).addClass("f2");
                    $(this).find("a").click(function () {
                        $(".s-hangye dd a").removeClass("cur").eq(index).addClass("cur");
                        var html = $(".hangye li").eq(index).html();
                        $(".s-hangye ul").hide();
                        $(".hangye2").show();
                        $(".hangye2 li").html(html);
                    });
                }
            }
            for (var i = 20; i < 30; i++) {
                if (i == index) {
                    $(this).addClass("f3");
                    $(this).find("a").click(function () {
                        $(".s-hangye dd a").removeClass("cur").eq(index).addClass("cur");
                        var html = $(".hangye li").eq(index).html();
                        $(".s-hangye ul").hide();
                        $(".hangye3").show();
                        $(".hangye3 li").html(html);
                    });
                }
            }
            for (var i = 30; i < $(".s-hangye dd").length; i++) {
                if (i == index) {
                    $(this).addClass("f4");
                    $(this).find("a").click(function () {
                        $(".s-hangye dd a").removeClass("cur").eq(index).addClass("cur");
                        var html = $(".hangye li").eq(index).html();
                        $(".s-hangye ul").hide();
                        $(".hangye4").show();
                        $(".hangye4 li").html(html);
                    });
                }
            }
        });
    }
    $('dd a.cur').trigger('click');
    /*合辑搜索*/
    $(document).on("click", "#colsearchbtn", function(){
        var baseUrl = '<?php echo str_replace('.html','/',SiteUrl::colList());?>';
        var baseUrl1 = '<?php echo SiteUrl::colList();?>';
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
                var searchConditions = conditions.join('-')+'<?php echo Yii::$app->params['htmlrule']?'.html':'/';?>';
                var url = baseUrl+searchConditions;
                window.location.href = url;
            }
            else
            {
                window.location.href = baseUrl1;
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
            var searchConditions = conditions.join('-')+'<?php echo Yii::$app->params['htmlrule']?'.html':'/';?>';
            var url = baseUrl+searchConditions;
            window.location.href = url;
        }
    })
});
</script>
