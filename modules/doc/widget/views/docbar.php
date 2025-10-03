<?php
use app\assets\PcAsset;
use app\modules\doc\models\DocReal;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<style>
a.commissionshare{
    position: relative;
    display: block;
    width: 75px;
    text-align: left;
}
.commissionshare .i-tips{
    position: absolute;
    right: 0px;
    top: -6px;
    display: block;
    height: 16px;
    text-align: center;
    padding-left: 8px;
    padding-right: 8px;
    font-size: 12px !important;
    line-height: 16px;
    border-radius: 11px 11px 11px 2px;
    color: #fff;
    background-color: #fc5531;
}
</style>
<div class="barfixed">
    <div class="bar barc wd12 flexbetwen">
        <?php if(!in_array($doc->ext,['mp3','mp4','zip','rar'])&&$doc->doc_type==1){?>
        <div class="barleft">
            <i class="iconfont icon-left-line no-prev" title="上一页" style="cursor:pointer;" id="prePageButton" disabled="disabled"></i>
            <span class="spage"><input class="number" type="text" value="1" id="pageNumInput"></span>
            <span class="counts"> / <?php echo $previewConfig['page_num'];?> </span>
            <i class="iconfont icon-right-line nextsmall" title="下一页" style="cursor:pointer;" id="nextPageButton"></i>
            <span class="iconfont icon-fangda4 fullbtn large_btn" title="全屏"></span>
            <span class="iconfont icon-fangda8 fangdabtn" title="放大"></span>
            <span class="iconfont icon-suoxiao6 suobtn" title="缩小"></span>
        </div>
        <?php }?>
        <div class="barright flexbetwen"  <?php if(in_array($doc->ext,['mp3','mp4','zip','rar'])||$doc->doc_type!=1){?> style="width:100%;" <?php }else{ ?>  style="width:650px;" <?php }?>>
            <div class="barbtn flexstart">
                <a href="javascript:;" class="setstarBtn dostars" title="评分"  data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>"><i class="iconfont icon-bianjiwenjian"></i>评分</a>
                <a href="javascript:;" class="favorBtn dofavor favordoc" title="收藏"  data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>"  data-tips="收藏"><i class="iconfont icon-alreadystar favoricon  <?php if(Yii::$app->controller->checkFavor(DocReal::shortTableName(),$doc->id)){ ?> active <?php }?>"></i>收藏</a>
                 <?php if(Yii::$app->controller->module->commissionconfig['on']){?>
                 <div>
                     <a href="javascript:;" class="posterBtn doshare commissionshare" data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>" data-type="doc" data-commission="1" data-url="<?php echo $doc->doc_type==2?\app\common\components\SiteUrl::colDetail($doc->id):\app\common\components\SiteUrl::docDetail($doc->id);?>"><i class="iconfont icon-share1"></i>分享<small class="i-tips" style="">赏</small></a>
                 </div>
                <?php }else{ ?>
                <div><a href="javascript:;" class="posterBtn doshare" title="分享"  data-cmd="weixin"><i class="iconfont icon-fenxiang3"></i>分享</a></div>
                <?php } ?>
                <?php if(Yii::$app->controller->module->printconfig['open']&&$doc->is_print&&$doc->doc_type==1&&!in_array($doc->ext,['mp3','mp4','zip','rar'])){ ?>
                <a href="javascript:;" class="printBtn localprint" data-id="<?php echo $doc->id;?>" ><i class="iconfont icon-dayin"></i>打印</a>
                <?php }?>
            </div>
            <div class="ppbtn">
                <a href="javascript:;" class="download downbtn"  data-id="<?php echo $doc->id;?>"><i class="iconfont icon-xiazai19"></i>立即下载</a>
                <?php if($doc->vip_free){?>
                <a href="javascript:;" class="download vip vipfree_downbtn"  data-id="<?php echo $doc->id;?>"><i class="iconfont icon-huiyuan4"></i>VIP免费下载</a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<div class="h20-line" id="det-bm"></div>
<style>
    .barfixed .bar .barright .ppbtn a:last-child{margin-right:0 !important;}
</style>