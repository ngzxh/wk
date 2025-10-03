<?php
use app\modules\doc\models\DocReal;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$this->title = $title;
?>

<div class="liss">
    <div class="innertop pd2">
        <span class="iconfont icon-left-line" id="goback"></span>
        <h2 class="title">我的收藏</h2>
    </div>
    <?php if(!empty($dataList)){?>
    <div class="list-container">
    <!-- 热推文档 -->
        <div class="hometab-content">
            <div class="doclist-box2 mydocpaylog" id="content_list">
                <?php foreach($dataList as $result){?>
                <dl class="clear">
                    <a href="<?php echo $result['url'];?>">
                        <div class="flt">
                            <img src="<?php echo Yii::$app->controller->makeThumb($result['thumb'],320,362);?>">
                            <div class="file-label"><img src="<?php echo $assetsUrl;?>/images/icon/<?php echo DocReal::getExtImgName($result['ext']);?>.png" /></div>
                        </div>
                        <div class="rigt">
                            <h3 class="tit"><?php echo $result['title'];?></h3>
                            <p class="descp"><?php echo $result['desc'];?></p>
                            <div class="other flexbetwen">
                                <div class="flexstart">
                                    <span><i class="iconfont icon-liulanjilu"></i><?php echo DocReal::getDocView($result['views']);?></span>
                                    <span><i class="iconfont icon-xiazai22"></i><?php echo DocReal::getDocDowns($result['downs']);?></span>
                                </div>
                                <span><i class="iconfont icon-jinbi2"></i><?php echo DocReal::getShowPriceForWap($result['coin_price']);?></span>
                            </div>
                        </div>
                    </a>
                </dl>
                <?php }?>
            </div>
            <?php
            if($pageCount>1)
            {
                echo \app\common\widget\SlideloadWidget::widget(['count'=>$count,'pageCount'=>$pageCount,'currentPage'=>$currentPage,'ajaxUrl'=>get_url()]);
            }
            ?>
        </div>
        <div style="height: 1rem;"></div>
    </div>
    <?php }else{ ?>
    <div class="czzbi zhuan ">
        <div class="uc-wallet cznum bgf pd2" id="content_list">
            <div class="nonedec">
                <div class="noimg">
                    <img src="<?php echo $assetsUrl;?>/images/no.png">
                    <p>暂无记录</p>
                </div>
            </div>
        </div>
    </div>
    <?php }?>
</div>
