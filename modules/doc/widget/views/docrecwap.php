<?php
use app\modules\doc\models\DocReal;
use app\common\components\SiteUrl;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<!--推荐文档-->
<?php if(!empty($recDocList)){ ?>
<div class="list-container">
    <!-- 热推文档 -->
    <div class="hometab-content">
        <div class="doclist-box2 bgf">
            <div class="hd1 flexbetwen">
                <div class="title flexstart"><h2>相关内容</h2></div>
                <div class="more">
                    <a href="<?php echo SiteUrl::docList($doc->cat_id);?>" >更多<span class="iconfont icon-right-line"></span></a>
                </div>
            </div>
            <?php foreach(array_slice($recDocList,0,5) as $result){?>
                <dl class="clear">
                    <a href="<?php echo SiteUrl::docDetail($result['id']);?>">
                        <div class="flt">
                            <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],320,362);?>">
                            <div class="file-label"><img src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png" /></div>
                        </div>
                        <div class="rigt">
                            <h3 class="tit"><?php echo $result['title'];?></h3>
                            <p class="descp"><?php echo $result['description'];?></p>
                            <div class="other flexbetwen">
                                <div class="flexstart">
                                    <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($result['views']);?></span>
                                    <?php if(Yii::$app->controller->module->docconfig['hidedowns']){ if($result['page_num']||$result->data['packfiles']){ ?>
                                     <span><i class="iconfont icon-flow-owner"></i><?php echo DocReal::getShowPageNum($result['page_num'],$result['ext'],string2array($result->data['packfiles']),'文件');?></span>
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
                    </a>
                </dl>
            <?php }?>
        </div>
        <a href="<?php echo SiteUrl::docList($doc->cat_id);?>">
            <button class="listmore-btn" >查看更多<i class="iconfont icon-right-line"></i></button>
        </a>
    </div>
</div>
<?php } ?>