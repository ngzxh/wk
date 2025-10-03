<?php
use app\common\components\SiteUrl;
use app\assets\WapAsset;
use app\modules\doc\models\DocReal;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>

<div class="searchye" style="min-height:95vh">
    <div class="innertop">
        <span class="iconfont icon-left-line" id="goback"></span>
        <h2 class="title">搜索结果</h2>
    </div>
    <div class="whiteHeight"></div>
    <div class="search-container pd2" style="margin-bottom:0.2rem;">
        <form action="<?php echo SiteUrl::searchSwitch();?>" method="get"  id="searchform" >
            <input  type="hidden" name="model_id" value="<?php echo $model_id;?>">
            <div class="header">
                <span class="commonback"  onclick="if($(this).siblings('input[name=keywords]').val()==''){message('请输入关键词');return;}$(this).parents('#searchform')[0].submit();"> <i class="iconfont icon-chazhao3"></i></span>
                <input type="text"   name="keywords" placeholder="输入关键词" autocomplete="off" value="<?php echo $kw;?>">
            </div>
        </form>
    </div>
    <?php if(!empty($hotWords)){?>
    <div class="searchcon1">
        <div class="topc flexbetwen">
            <h2>热门搜索</h2>
        </div>
        <div class="searchold flexstart">
            <?php foreach($hotWords as $hotword){?>
            <a href="<?php echo SiteUrl::search($hotword['content_model_id'],$hotword['keyword']);?>"><?php echo $hotword['keyword'];?></a>
            <?php }?>
        </div>
    </div>
    <?php }?>
    <div class="list-container pd2" >
        <?php if($kw!=''){ ?>
        <div class="search-tips">找到<b class="red"><?php echo $count;?></b>条<span>"<b class="gren"><?php echo $kw;?></b>"</span>的相关内容</div>
        <?php } ?>
        <?php if(!empty($resultList)){ ?>
        <div class="schresultlist" style="display: block;" id="content_list" >
            <?php if(is_array($resultList))foreach($resultList as $result){?>
            <a href="<?php echo $result['doc_type']==2?SiteUrl::colDetail($result['id']):SiteUrl::docDetail($result['id']); ?>">
                <div class="searchitem">
                    <div class="flt">
                        <img class="thumb" src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],200,240);?>" >
                        <div class="file-label"><img src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png"  /></div>
                    </div>
                    <div class="rigt">
                        <h3 class="tit"><?php echo $result['title'];?></h3>
                        <p class="descp"><?php echo $result['description'];?></p>
                        <div class="other flexbetwen">
                            <div class="flexstart">
                                <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($result['views']);?></span>
                                <?php if(Yii::$app->controller->module->docconfig['hidedowns']){ if($result['page_num']||$result['packfiles']){ ?>
                                    <span><i class="iconfont icon-flow-owner"></i><?php echo DocReal::getShowPageNum($result['page_num'],$result['ext'],string2array($result['packfiles']),'文件');?></span>
                                <?php }}else{ ?>
                                    <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($result['downs']);?></span>
                                <?php }?>
                            </div>
                            <?php if(Yii::$app->controller->module->docconfig['hidecoin']){ ?>
                                <span><i class="iconfont icon-shijian9"></i><?php echo get_date($result['create_time'],'Y-m-d');?></span>
                            <?php }else{ ?>
                                <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($result['coin_price']);?></span>
                            <?php }?>

                        </div>
                    </div>
                </div>
            </a>
            <?php }?>
        </div>
        <?php
        if($pageCount>1)
        {
            echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
        }
        ?>
        <?php }else{ ?>
        <!-- 无结果 -->
        <div class="schnone"  style="<?php if($kw==''){?> display:none; <?php }?>">
            <span class="iconfont icon-file-full"><span class="iconfont icon-chazhao_l"></span></span>
            <span>暂无相关结果</span>
        </div>
        <?php }?>
    </div>
    <div style="height: 2rem;"></div>
</div>
