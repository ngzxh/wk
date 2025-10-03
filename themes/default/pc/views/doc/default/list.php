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
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
$keywordName = MultiSearchUrl::getSelfInstance([])->keywordName;
?>
<?php $this->registerCssFile($assetsUrl.'/css/list.css');?>
<?php if(!empty($chapterTreeData)){ ?>
<link href="<?php echo $pluginsUrl;?>/jstree/themes/proton/style.css" rel="stylesheet"/>
<script src="<?php echo $pluginsUrl;?>/jstree/jstree.js"></script>
<?php }?>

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
<!-- list主体 -->
<div class="listmain wd12 flexbetwen astart">
    <div class="w280 listl">
        <?php if(!empty($chapterTreeData)){ ?>
        <div class="nav" >
            <h2>章节</h2>
            <div id="chapterTree" style="padding:10px;"></div>
        </div>
        <?php }else{ ?>
        <div class="nav">
                <h2>全部分类</h2>
                <?php if(Yii::$app->controller->module->docconfig['catlevel']>1){?>
                    <div id="doc_cats" class="menuTree">
                        <ul>
                            <?php if(is_array($menuList))foreach($menuList as $menu){?>
                                <li class="<?php if(!empty($menu['childs'])){?> parent <?php }else{ ?> child <?php }?> one <?php if(in_array($menu['cat_id'],$parentCatIds)){ echo 'expanded';}?>">
                                    <a href="<?php echo $menu['url'];?>" class="flexbetwen top" rel="1">
                                        <span><i class="iconfont icon-fenlei2"></i><?php echo $menu['title'];?></span>
                                        <span class="iconfont icon-arrow-down"></span>
                                    </a>
                                    <?php if(!empty($menu['childs'])){?>
                                        <ul class="sub"  style="<?php if(in_array($menu['cat_id'],$parentCatIds)){ echo 'display:block;';}?>">
                                            <?php foreach($menu['childs']  as $submenu){?>
                                                <li class="<?php if(!empty($submenu['childs'])){?> parent <?php }else{ ?> child <?php }?>  <?php if(in_array($submenu['cat_id'],$parentCatIds)){ echo 'expanded active';}?>"><a href="<?php echo $submenu['url'];?>" class="  stop" ><i class="iconfont icon-right-s"></i><?php echo $submenu['title'];?></a>
                                                    <?php if(!empty($submenu['childs'])){?>
                                                        <ul class="subs" style="<?php if(in_array($submenu['cat_id'],$parentCatIds)){ echo 'display:block;';}?>">
                                                            <?php foreach($submenu['childs']  as $thirdmenu){?>
                                                                <li class="child <?php if(in_array($thirdmenu['cat_id'],$parentCatIds)){ echo 'active';}?>">
                                                                    <a href="<?php echo $thirdmenu['url'];?>" class="sstop" ><i class="iconfont icon-right-s"></i><?php echo $thirdmenu['title'];?></a>
                                                                </li>
                                                            <?php }?>
                                                        </ul>
                                                    <?php }?>
                                                </li>
                                            <?php }?>
                                        </ul>
                                    <?php }?>
                                </li>
                            <?php }?>
                        </ul>
                    </div>
                <?php }else{ ?>
                    <ul class="list">
                        <?php if(is_array($menuList))foreach($menuList as $menu){?>
                            <li class="<?php if($menu['cat_id']==$catId){ echo 'active';} ?>"><a href="<?php echo $menu['url'];?>" ><span><?php echo $menu['title'];?></span> <i class="icon iconfont icon-right-line icon-next <?php if($menu['cat_id']==$catId){ echo 'active';} ?>"></i></a></li>
                        <?php }?>
                    </ul>
                <?php }?>
            </div>
        <?php }?>
        <?php if(!empty($recDocList)){?>
        <div class="ketuij radius">
            <div class="rank_box p20">
                <div class="hd1 title flexbetwen">
                    <h3><a href="javascript:;" >推荐<?php echo Yii::$app->controller->module->docconfig['docname']; ?></a></h3>
                    <a href="<?php echo SiteUrl::docList();?>" class="more" target="_blank">更多<i class="iconfont icon-right-line"></i></a>
                </div>
                <ul class="column mt10">
                    <?php if(is_array($recDocList))foreach($recDocList as $k=>$recDoc){?>
                    <li>
                        <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank" title="<?php echo $recDoc->title;?>"  class="list_txt row acenter" >
                            <span class="num num<?php echo ($k+1);?>"><?php echo ($k+1);?></span>
                            <p class="ml5"><?php echo str_cut($recDoc->title,0,13);?></p>

                            <img class="icog"  src="<?php echo $assetsUrl;?>/images/icon/s-<?php echo DocReal::getExtImgName($recDoc->ext);?>.png"/>
                            <?php if($recDoc->is_elected){?><div class="good-label ml5 shrink">精品</div><?php }?>
                        </a>
                        <a href="<?php echo SiteUrl::docDetail($recDoc->id);?>" target="_blank"  class="list_pic row acenter mt10" style="display: <?php echo $k==0?'flex':'none';?>">
                            <div class="file_pic row jcenter">
                                <?php if($recDoc->is_original){?><div class="original_icon">原创</div><?php }?>
                                <img class="img2 " src="<?php echo Yii::$app->controller->makeThumb($recDoc->thumb,494,278,2);?>">
                                <div class="maskbg row aend between">
                                    <div class="bor_white fontS12 fontC07"><?php echo DocReal::typeOptions($recDoc->doc_type);?></div>
                                    <div class="txt">
                                        <span class="iconfont icon-huo"></span><?php echo DocReal::getDocDowns($recDoc->downs);?>
                                    </div>
                                </div>
                            </div>
                            <div class="lineH18 column fontC02 fontS12 ml10">
                                <p>栏目：<?php echo DocReal::getTopCatName($recDoc->root_cat_id);?></p>
                                <p>上传时间：<?php echo get_date($recDoc->create_time,'Y-m-d');?></p>
                                <p>标签：<?php echo DocReal::getFirstTag($recDoc->tags);?></p>
                                <?php if(Yii::$app->controller->module->docconfig['hideownernick']){ if($recDoc->page_num||$recDoc->data->packfiles){ ?>
                                    <p><?php echo $recDoc->data->packfiles?'文件数量：':'页数：';?><?php echo DocReal::getShowPageNum($recDoc->page_num,$recDoc->ext,string2array($recDoc->data->packfiles));?></p>
                                <?php }}else{ ?>
                                    <p>作者：<?php echo Yii::$app->controller->getOwnername($recDoc->user->user_id,$recDoc->user->nick_name);?></p>
                                <?php }?>
                                <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ if($recDoc->filesize) { ?>
                                    <p>大小：<?php echo sizecount($recDoc->filesize);?></p>
                                <?php }}else{ ?>
                                    <p>价格：<?php echo DocReal::getShowPrice($recDoc->coin_price);?></p>
                                <?php }?>
                            </div>
                        </a>
                    </li>
                    <?php }?>
                </ul>
            </div>
        </div>
        <?php }?>
        <!-- 推荐机构 -->
        <?php if(Yii::$app->controller->module->baseconfig['open_org']){?>



        <?php }?>
        <div class="hothtag radius p20">
            <div class="hd1 title flexbetwen">
                <h3><a href="javascript:;">热门标签</a></h3>
            </div>
            <div class="home_labels tagbox row">
                <?php if(is_array($hotTags))foreach($hotTags as $tag){ ?>
                    <a href="<?php echo SiteUrl::tagLink($tag->pinyin);?>" target="_blank"><?php echo $tag->tag;?></a>
                <?php }?>
            </div>
        </div>
    </div>
    <style>

    
   
    
    
    </style>
 
    <div class="w965 listr">
        <div class="scate">
            <div class="introduce">
                <div class="hd flexstart">
                    <h1><?php echo $cat_name?$cat_name:'所有'.Yii::$app->controller->module->docconfig['docname'];?></h1>
                    <div class="hot1"><span>(<small><?php echo numconvert($count);?></small> 篇<?php echo Yii::$app->controller->module->docconfig['docname']; ?>)</span><i class="icon iconfont icon-rehot" style="display:none"></i></div>
                </div>
                <div class="selector">
                    <?php
                        if(is_array($extConfigList))foreach($extConfigList as $extConfig){
                            if(empty($extConfig['options'])||$extConfig['show']==false||$extConfig['dropdown']==true)continue;
                    ?>

                    <div class="Search_jobs_form_list search_more cc">
                        <div class="Search_jobs_name"><?php echo $extConfig['title'];?></div>
                        <div class="Search_jobs_sub">
                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array($extConfig['key'])))->createSearchCondition();?>" class="Search_jobs_sub_a  <?php if(!in_array($extConfig['key'],$conditionsTypes)){ ?> Search_jobs_sub_cur <?php }?> ">全部</a>
                            <?php if(is_array($extConfig['options']))foreach($extConfig['options'] as $k=>$v){?>
                            <span>
                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,$extConfig['key']=>$k)))->createSearchCondition(); ?>" class="Search_jobs_sub_a <?php if(in_array($extConfig['key'].$k,$searchConditions)){?> Search_jobs_sub_cur <?php }?>"><?php echo $v;?></a>
                            </span>
                            <?php }?>
                        </div>
                    </div>

                    <?php }?>
                    <div  class="dropdownSearchBlock flexstart">
                        <?php
                        if(is_array($extConfigList))foreach($extConfigList as $extConfig){
                            if(empty($extConfig['options'])||$extConfig['show']==false||$extConfig['dropdown']==false)continue;
                        ?>
                        <div class="searchunit">
                            <div class="Search_name" ><?php echo $extConfig['title'];?></div>
                            <div class="Search_more">
                                <?php if(!in_array($extConfig['key'],$conditionsTypes)){ ?><span class="Search_more_s"><?php echo $extConfig['title'];?></span><?php } ?>
                                <?php
                                if(is_array($extConfig['options']))foreach($extConfig['options'] as $k=>$v){
                                    if(in_array($extConfig['key'].$k,$searchConditions)){
                                 ?>
                                     <span class="Search_more_s on"><?php echo $v;?></span>
                                 <?php }}?>
                                <i class="iconfont icon-arrow-down"></i>
                                <div class="Search_more_list none">
                                    <ul>
                                        <li>
                                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array($extConfig['key'])))->createSearchCondition();?>" ><?php echo $extConfig['title'];?></a>
                                        </li>
                                        <?php if(is_array($extConfig['options']))foreach($extConfig['options'] as $k=>$v){?>
                                            <li>
                                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,$extConfig['key']=>$k)))->createSearchCondition();?>"><?php echo $v;?>
                                                </a>
                                            </li>
                                        <?php }?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php }?>
                    </div>
                    <?php if(Yii::$app->controller->module->docconfig['dropdown']){ ?>
                    <div  class="dropdownSearchBlock flexstart">
                        <div class="searchunit">
                            <div class="Search_name" >权限</div>
                            <div class="Search_more">
                                <?php if(!in_array('vp',$conditionsTypes)){ ?><span class="Search_more_s">权限</span><?php } ?>
                                <?php if(is_array(Yii::$app->controller->docFilterConfig['vpConfig']))foreach(Yii::$app->controller->docFilterConfig['vpConfig'] as $k=>$v){
                                    if(in_array('vp'.$k,$searchConditions)){
                                 ?>
                                 <span class="Search_more_s on"><?php echo $v;?></span>
                                 <?php }}?>
                                <i class="iconfont icon-arrow-down"></i>
                                <div class="Search_more_list none">
                                    <ul>
                                       <li>
                                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('vp')))->createSearchCondition();?>" >权限</a>
                                        </li>
                                        <?php if(is_array(Yii::$app->controller->docFilterConfig['vpConfig']))foreach(Yii::$app->controller->docFilterConfig['vpConfig'] as $k=>$v){?>
                                        <li>
                                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'vp'=>$k)))->createSearchCondition();?>"><?php echo $v;?>
                                            </a>
                                        </li>
                                       <?php }?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="searchunit" >
                            <div class="Search_name" >属性</div>
                            <div class="Search_more">
                                <?php if(!in_array('sp',$conditionsTypes)){ ?><span class="Search_more_s">属性</span><?php } ?>
                                <?php if(is_array(Yii::$app->controller->docFilterConfig['spConfig']))foreach(Yii::$app->controller->docFilterConfig['spConfig'] as $k=>$v){
                                    if(in_array('sp'.$k,$searchConditions)){
                                        ?>
                                        <span class="Search_more_s on"><?php echo $v;?></span>
                                    <?php }}?>
                                <i class="iconfont icon-arrow-down"></i>
                                <div class="Search_more_list none">
                                    <ul>
                                        <li>
                                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('sp')))->createSearchCondition();?>" >属性</a>
                                        </li>
                                        <?php if(is_array(Yii::$app->controller->docFilterConfig['spConfig']))foreach(Yii::$app->controller->docFilterConfig['spConfig'] as $k=>$v){?>
                                            <li>
                                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'sp'=>$k)))->createSearchCondition();?>"><?php echo $v;?>
                                                </a>
                                            </li>
                                        <?php }?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="searchunit">
                            <div class="Search_name">页数</div>
                            <div class="Search_more">
                                <?php if(!in_array('pr',$conditionsTypes)){?><span class="Search_more_s">页数</span><?php }?>
                                <?php if(is_array(Yii::$app->controller->docFilterConfig['prConfig']))foreach(Yii::$app->controller->docFilterConfig['prConfig'] as $k=>$v){
                                    if(in_array('pr'.$k,$searchConditions)){
                                 ?>
                                    <span class="Search_more_s on"><?php echo $v['title'];?></span>
                                <?php }}?>
                                <i class="iconfont icon-arrow-down"></i>
                                <div class="Search_more_list none">
                                    <ul>
                                        <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('pr')))->createSearchCondition();?>" >页数</a></li>
                                        <?php if(is_array(Yii::$app->controller->docFilterConfig['prConfig']))foreach(Yii::$app->controller->docFilterConfig['prConfig'] as $k=>$v){?>
                                            <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'pr'=>$k)))->createSearchCondition();?>"><?php echo $v['title'];?></a></li>
                                        <?php }?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="searchunit">
                            <div class="Search_name">日期</div>
                            <div class="Search_more">
                                <?php if(!in_array('tr',$conditionsTypes)){?><span class="Search_more_s">日期</span><?php }?>
                                <?php if(is_array(Yii::$app->controller->docFilterConfig['trConfig']))foreach(Yii::$app->controller->docFilterConfig['trConfig'] as $k=>$v){
                                    if(in_array('tr'.$k,$searchConditions)){
                                ?>
                                    <span class="Search_more_s on"><?php echo $v['title'];?></span>
                               <?php }}?>
                                <i class="iconfont icon-arrow-down"></i>
                                <div class="Search_more_list none">
                                    <ul>
                                        <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('tr')))->createSearchCondition();?>" >日期</a></li>
                                        <?php if(is_array(Yii::$app->controller->docFilterConfig['trConfig']))foreach(Yii::$app->controller->docFilterConfig['trConfig'] as $k=>$v){?>
                                            <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'tr'=>$k)))->createSearchCondition();?>"><?php echo $v['title'];?></a></li>
                                        <?php }?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                         <div class="searchunit flexstart" style="margin-left:5px;">
                             <form  class="flexbetwen astart" method="GET" id="docsearchform" onsubmit="$('#docsearchbtn').click();return false;">
                                <div class="listkey">
                                   <input type="text" name="dockw" id="dockw" value="<?php echo $kw;?>" placeholder="输入关键词">
                                </div>
                             </form>
                              <div class="flexend lisbtno" style="margin-left: 10px;">
                                <a href="javascript:;" class="soubtns" id="docsearchbtn">搜索</a>
                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterAll'=>true))->createSearchCondition();?>" class="reset">重置</a>
                              </div>
                          </div>
                    </div>
                    <?php }else{ ?>
                    <div class="Search_jobs_form_list search_more cc">
                        <div class="Search_jobs_name">页数</div>
                        <div class="Search_jobs_sub">
                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('pr')))->createSearchCondition();?>" class="Search_jobs_sub_a   <?php if(!in_array('pr',$conditionsTypes)){ ?> Search_jobs_sub_cur <?php }?>  ">全部</a>
                            <?php if(is_array(Yii::$app->controller->docFilterConfig['prConfig']))foreach(Yii::$app->controller->docFilterConfig['prConfig'] as $k=>$v){?>
                                <span>
                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'pr'=>$k)))->createSearchCondition();?>" class="Search_jobs_sub_a <?php if(in_array('pr'.$k,$searchConditions)){?> Search_jobs_sub_cur <?php }?>  "><?php echo $v['title'];?></a>
                            </span>
                            <?php }?>
                        </div>
                    </div>
                    <div class="Search_jobs_form_list search_more cc">
                        <div class="Search_jobs_name">日期</div>
                        <div class="Search_jobs_sub">
                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('tr')))->createSearchCondition();?>" class="Search_jobs_sub_a   <?php if(!in_array('tr',$conditionsTypes)){ ?> Search_jobs_sub_cur <?php }?>  ">全部</a>
                            <?php if(is_array(Yii::$app->controller->docFilterConfig['trConfig']))foreach(Yii::$app->controller->docFilterConfig['trConfig'] as $k=>$v){?>
                             <span>
                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'tr'=>$k)))->createSearchCondition();?>" class="Search_jobs_sub_a <?php if(in_array('tr'.$k,$searchConditions)){?> Search_jobs_sub_cur <?php }?>  "><?php echo $v['title'];?></a>
                            </span>
                            <?php }?>
                        </div>
                    </div>
                    <div class="Search_jobs_form_list search_more cc">
                        <div class="Search_jobs_name">权限</div>
                        <div class="Search_jobs_sub">
                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('vp')))->createSearchCondition();?>" class="Search_jobs_sub_a   <?php if(!in_array('vp',$conditionsTypes)){ ?> Search_jobs_sub_cur <?php }?>  ">全部</a>
                            <?php if(is_array(Yii::$app->controller->docFilterConfig['vpConfig']))foreach(Yii::$app->controller->docFilterConfig['vpConfig'] as $k=>$v){?>
                                <span>
                                    <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'vp'=>$k)))->createSearchCondition();?>" class="Search_jobs_sub_a <?php if(in_array('vp'.$k,$searchConditions)){?> Search_jobs_sub_cur <?php }?>  "><?php echo $v;?></a>
                                </span>
                            <?php }?>
                        </div>
                    </div>
                    <div class="Search_jobs_form_list search_more cc">
                        <div class="Search_jobs_name">属性</div>
                        <div class="Search_jobs_sub">
                            <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterTypes'=>array('sp')))->createSearchCondition();?>" class="Search_jobs_sub_a   <?php if(!in_array('sp',$conditionsTypes)){ ?> Search_jobs_sub_cur <?php }?>  ">全部</a>
                            <?php if(is_array(Yii::$app->controller->docFilterConfig['spConfig']))foreach(Yii::$app->controller->docFilterConfig['spConfig'] as $k=>$v){?>
                                <span>
                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'sp'=>$k)))->createSearchCondition();?>" class="Search_jobs_sub_a <?php if(in_array('sp'.$k,$searchConditions)){?> Search_jobs_sub_cur <?php }?>  "><?php echo $v;?></a>
                                </span>
                            <?php }?>
                        </div>
                    </div>
                    <div  class="dropdownSearchBlock flexstart">
                        <div class="searchunit flexstart" >
                            <div class="Search_name" style="display: inline-block">搜索</div>
                            <form  class="flexbetwen astart" method="GET" id="docsearchform" onsubmit="$('#docsearchbtn').click();return false;">
                                <div class="listkey">
                                    <input type="text" name="dockw" id="dockw" value="<?php echo $kw;?>" placeholder="输入关键词" style="margin-left:0px;">
                                </div>
                            </form>
                            <div class="flexend lisbtno" style="margin-left: 10px;">
                                <a href="javascript:;" class="soubtns" id="docsearchbtn">搜索</a>
                                <a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId),'filterAll'=>true))->createSearchCondition();?>" class="reset">重置</a>
                            </div>
                        </div>
                    </div>

                    <?php }?>


                </div>
            </div>
            <?php if(count($resultList)>0){?>
            <div class="doc">
                <ul class="sort cc">
                    <?php if(is_array(Yii::$app->controller->docFilterConfig['sortConfig']))foreach(Yii::$app->controller->docFilterConfig['sortConfig'] as $k=>$v){?>
                    <li><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::docList(),'conditions'=>array('c'=>$catId,'st'=>$k)))->createSearchCondition();?>" <?php if(in_array('st'.$k,$searchConditions)||(empty($st)&&$k==1)){?> class="active" <?php }?>><?php echo $v['title'];?></a></li>
                    <?php }?>
                </ul>
                <ul class="doc-list">
                    <?php foreach($resultList as $result){?>
                    <li>
                        <div class="listlt">
                            <a href="<?php echo SiteUrl::docDetail($result['id']);?>" class="flexstart" target="_blank">
                                <div class="front cover">
                                    <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],320,362);?>"  />
                                    <img class="doc1"  src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png">
                                </div>
                                <div class="mane">
                                    <div class="doc-title"><?php echo $result['title'];?></div>
                                    <div class="intros"><?php echo $result['description'];?></div>
                                    <div class="infos flexstart">
                                        <span><em class="iconfont icon-shijian9"></em><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                                        <?php if($result['filesize']){?><span><em class="iconfont icon-flow-owner"></em><?php echo sizecount($result['filesize']);?></span><?php }?>
                                        <?php if($result['page_num']>0){?><span><em class="iconfont icon-zixunzhongxin"></em><?php echo DocReal::getShowPageNum($result['page_num'],$result['ext']);?></span><?php }?>
                                        <span><em class="iconfont icon-liulan6"></em><?php echo DocReal::getDocView($result['views']);?></span>
                                        <?php if(!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
                                        <span><em class="iconfont icon-xiazai"></em><?php echo DocReal::getDocDowns($result['downs']);?></span>
                                        <?php }?>
                                        <?php if(!Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                                        <span><em class="iconfont icon-jinbi2"></em><?php echo DocReal::getShowPrice($result['coin_price']);?></span>
                                        <?php } ?>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <a href="javascript:;"  class="dofavor fav"  data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $result['id'];?>"  data-tips="收藏"><i class="iconfont icon-alreadystar favoricon <?php if(Yii::$app->controller->checkFavor(DocReal::shortTableName(),$result['id'])){ ?> active <?php }?>"  ></i></a>
                    </li>
                    <?php }?>
                </ul>
                <div class="page">
                    <div class="count">
                        共<?php echo $pageCount;?>页/<?php echo $count;?>条
                    </div>
                    <?php  echo LinkPager::widget(['pagination' => $pages,'maxButtonCount' => 10,'options'=>['class'=>'paging'],'nextPageLabel' => '下一页','prevPageLabel' => '上一页',]);?>
                </div>
            </div>
            <?php }else{
                $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/pc/views/layouts/_listempty.php');$this->endContent();
            }?>
        </div>
    </div>
</div>
<script src="<?php echo $assetsUrl;?>/js/JQuery.MenuTree.js"></script>
<script>
$(document).ready(function()
{
    initLeftScroll();

    $('#chapterTree').jstree({
        "core": {
            'data': JSON.parse('<?php echo json_encode($chapterTreeData);?>'),
            'check_callback': true,
            'themes': {
                'name': 'proton',
                'responsive': true
            }
        },

        "plugins" : [ "checkbox" ],
        "checkbox" : {
            'tie_selection': false,
            'keep_selected_style': false,
            'whole_node': false
        },

    }).on("loaded.jstree", function (event, data) {
        $('#chapterTree').jstree().open_all();
        $('#chapterTree').jstree().hide_icons();
    }).on("select_node.jstree", function (e, data){
        var node = data.node;
        if($(node)[0].children.length==0&&node.a_attr.href!='')
        {
            window.location.href=node.a_attr.href;
        }
    });
})
$('#doc_cats').menuTree();
$('#doc_cats ul li a').click(function(){
    setTimeout(function(){
        initLeftScroll();
    },500);
})
function initLeftScroll()
{
    var height = $('#doc_cats ul').height();
    if(height>600)
    {
        $('#doc_cats').css('overflow-y','auto');
    }
    else
    {
        $('#doc_cats').css('overflow-y','hidden');
    }
}

$('.Search_more').hover(function(){
    $(this).find('.none').show();
    },function(){
        //$(this).find('.Search_more_s').removeClass('on');
        $(this).find('.none').hide();
    }
);

$('.Search_more_list li').click(function(){
    $(this).parents('.Search_more').find('.Search_more_s').addClass('on');
    $(this).parents('.Search_more').find('.Search_more_s').html($(this).text());
})
$(document).on("click", "#docsearchbtn", function(){
    var baseUrl = '<?php echo str_replace('.html','/',SiteUrl::docList());?>';
    var baseUrl1 = '<?php echo SiteUrl::docList();?>';
    var searchConditions = JSON.parse('<?php echo json_encode($searchConditions);?>');
    var keywordName = '<?php echo $keywordName;?>';
    var kw = $('#dockw').val();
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
</script>
