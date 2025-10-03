<?php
use app\common\components\SiteUrl;
use app\common\components\MultiSearchUrl;
use app\assets\WapAsset;
use app\modules\doc\models\DocReal;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $metaInfo[0];
Yii::$app->controller->keywords = $metaInfo[1];
Yii::$app->controller->description = $metaInfo[2];
Yii::$app->controller->searchtitle = $metaInfo[1];
?>

<div class="liss ">
    <div class="innertop pd2">
        <span class="iconfont icon-left-line" id="goback"></span>
        <h2 class="title"><?php echo Yii::$app->controller->module->docconfig['colname'];?>列表</h2>
        <a class="gotosearch" href="<?php echo SiteUrl::search(getSysconfigValue('default_search_model'));?>">
            <span class="iconfont icon-chazhao6">
                <i></i>
            </span>
        </a>
    </div>
    <div style="height: .9rem;"></div>
    <div class="sel-list">
        <ol class="clear flexbetwen">
            <?php if(is_array(Yii::$app->controller->docFilterConfig['sortConfigWap']))foreach(Yii::$app->controller->docFilterConfig['sortConfigWap'] as $k=>$v){?>
                <li <?php if(in_array('st'.$k,$searchConditions)||(empty($st)&&$k==1)){?> class="active" <?php }?> ><a href="<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId,'st'=>$k)))->createSearchCondition();?>"><?php echo $v['title'];?></a></li>
            <?php }?>
            <li class="shaibtn"><a href="javascript:;">筛选</a></li>
        </ol>
        <div class="sel-list-li shaishow">
            <form id="filterform">
                <div class="outside-sxbox" hidden="" style="display: block;">
                    <div class="sxbox">
                        <?php
                        if(is_array($extConfigList))foreach($extConfigList as $extConfig){
                            if(empty($extConfig['options']))continue;
                        ?>
                        <div class="sx-tit"><?php echo $extConfig['title'];?></div>
                        <div class="sx-ccontent">
                            <a href="javascript:;" class="<?php if(!in_array($extConfig['key'],$conditionsTypes)){ ?> active <?php }?>" data-key="<?php echo $extConfig['key'];?>" data-value="0">不限</a>
                            <?php
                            if(is_array($extConfig['options']))foreach($extConfig['options'] as $k=>$v){?>
                                <a href="javascript:;" class="<?php if(in_array($extConfig['key'].$k,$searchConditions)){?> active <?php }?>" data-key="<?php echo $extConfig['key'];?>" data-value="<?php echo $k;?>"><?php echo $v;?></a>
                            <?php }?>
                        </div>
                        <?php }?>
                        <div class="sx-tit">权限</div>
                        <div class="sx-ccontent">
                            <a href="javascript:;" <?php if(!in_array('vp',$conditionsTypes)){ ?> class="active"  <?php }?> data-key="vp" data-value="0">不限</a>
                            <?php if(is_array(Yii::$app->controller->docFilterConfig['vpConfig']))foreach(Yii::$app->controller->docFilterConfig['vpConfig'] as $k=>$v){?>
                                <a href="javascript:;" <?php if(in_array('vp'.$k,$searchConditions)){?> class="active" <?php } ?> data-key="vp" data-value="<?php echo $k;?>" ><?php echo $v;?></a>
                            <?php }?>
                        </div>
                        <div class="sx-tit">属性</div>
                        <div class="sx-ccontent">
                            <a href="javascript:;" <?php if(!in_array('sp',$conditionsTypes)){ ?> class="active" <?php } ?> data-key="sp" data-value="0">不限</a>
                            <?php if(is_array(Yii::$app->controller->docFilterConfig['spConfig']))foreach(Yii::$app->controller->docFilterConfig['spConfig'] as $k=>$v){?>
                                <a href="javascript:;" <?php if(in_array('sp'.$k,$searchConditions)){?> class="active" <?php } ?> data-key="sp" data-value="<?php echo $k;?>" ><?php echo $v;?></a>
                            <?php }?>
                        </div>
                    </div>
                    <div class="sx-submit">
                        <div class="pd3">
                            <button type="button" class="sxbtn2" onclick="window.location.href='<?php echo MultiSearchUrl::getSelfInstance(array('url'=>SiteUrl::colList(),'conditions'=>array('c'=>$catId),'filterAll'=>true))->createSearchCondition();?>'">重  置</button>
                            <button type="button" class="sxbtn1" id="confirmFilter">确  定</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="list-container">
        <!-- 热推文档 -->
        <?php if(count($resultList)>0){?>
            <div class="hometab-content">
                <ul  class="collist-box bgf" id="content_list">
                    <?php foreach($resultList as $result){?>
                    <a href="<?php echo SiteUrl::colDetail($result['id']);?>" >
                        <li class="item">
                            <div class="item-left">
                                <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],470,300);?>">
                            </div>
                            <div class="item-right">
                                <div class="tit"><?php echo $result['title']?></div>
                                <p class="descp"><?php echo $result['description']?></p>
                                <div class="other flexbetwen">
                                    <div class="flexstart">
                                        <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($result['views']);?></span>
                                        <?php if(!Yii::$app->controller->module->docconfig['hidedowns']){ ?>
                                        <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($result['downs']);?></span>
                                        <?php }else{ ?>
                                        <span><i class="iconfont icon-doc-line"></i><?php echo $result['doc_num'];?>篇</span>
                                        <?php }?>
                                    </div>
                                    <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                                    <span><i class="iconfont icon-shijian9"></i><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                                    <?php }else{ ?>
                                    <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($result['coin_price']);?></span>
                                    <?php }?>
                                </div>
                            </div>
                        </li>
                    </a>
                    <?php } ?>
                </ul>
                <?php
                if($pageCount>1)
                {
                    echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
                }
                ?>
            </div>
            <?php }else{ ?>
            <div class="searchye" style="min-height:80vh">
                <div class="schnone" >
                    <span class="iconfont icon-file-full" style="margin: 0 auto;padding-top: 40%;"><span class="iconfont icon-chazhao_l"></span></span>
                    <span>暂无数据</span>
                </div>
            </div>
        <?php }?>
    </div>
    <div style="height: 1rem;"></div>
</div>
<script>
    $(function(){
        //菜单切换
        $('.sel-list ol li').click(function(event) {
            $(this).addClass('active').siblings().removeClass('active');
            if($('.shaibtn').hasClass('active')){
                $('.shaishow').toggle();
            }else{
                $('.shaishow').hide();
            }
        });

        $("#filterform a").click(function(){
            $(this).addClass('active').siblings().removeClass('active');
        })

        $('#confirmFilter').click(function(){
            var baseUrl = '<?php echo SiteUrl::colList();?>';
            var data = [];
            <?php if($catId){ ?> data[data.length] = "c<?php echo $catId;?>"; <?php }?>
            <?php if($st){ ?> data[data.length] = "st<?php echo $st;?>"; <?php }?>
            $("#filterform a.active").each(function(){
                if($(this).data('value')>0)
                {
                    data[data.length] = $(this).data('key')+$(this).data('value');
                }
            })
            if(data.length>0)
            {
                baseUrl += data.join("-")+'/';
            }
            window.location.href=baseUrl;
        })
    });
</script>
