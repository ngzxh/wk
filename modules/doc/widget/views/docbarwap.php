<?php
use app\modules\doc\models\DocReal;
use app\assets\WapAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
?>
<div class="docbottom-bar flexbetwen">
    <div class="leftpart flexbetwen" >
        <a  href='<?php echo \app\common\components\SiteUrl::home();?>' >
            <i class='iconfont icon-shouye4'></i>首页
        </a>
        <a  href='<?php echo \app\common\components\SiteUrl::catlist();?>' >
            <i class='iconfont  icon-fenlei12 '></i>分类
        </a>
        <a  href='<?php echo \app\common\components\SiteUrl::ucenter();?>' >
            <i class='iconfont icon-wode7'></i>我的
        </a>
        <!--
        <a href="javascript:;" class="favorBtn dofavor favorself <?php if(Yii::$app->controller->checkFavor(DocReal::shortTableName(),$doc->id)){ ?> on <?php } ?> "  data-table_name="<?php echo DocReal::shortTableName();?>" data-id="<?php echo $doc->id;?>"  data-tips="收藏">
            <i class="iconfont icon-shoucang9"></i><span class="tip">收藏</span>
        </a>

        <a class='savetomail' href='javascript:;' data-table_name="<?php /*echo DocReal::shortTableName();*/?>"  data-id='<?php /*echo $doc->id;*/?>'>
            <i class='iconfont icon-wenjiandaochu'></i>转存
        </a>
        -->
    </div>
    <?php if($docConfig['realfree']||$docConfig['hasRights']||$docConfig['vipfreeDown']){ ?>
        <div class="middlepart">
            <a class='downbtn' href="javascript:;"><i class="iconfont icon-xiazai19"></i>立即下载</a>
        </div>
    <?php }else{ ?>
    <?php if($doc->vip_free){?>
        <div class="middlepart" style="display:<?php echo $doc->is_vip?'block':'none';?>;">
            <a class='vipfree_downbtn' href="javascript:;"><i class="iconfont icon-xiazai19"></i>立即下载</a>
        </div>
        <!--
        <div class="middlepart vips" style="display:<?php echo $doc->is_vip?'block':'none';?>;"  >
            <a class='vipfree_downbtn'>
                <span class="price1">￥0.00<i>原价￥<?php echo $docConfig['old_price'];?></i></span>
                <span class="dvip">VIP免费下载</span>
            </a>
        </div>
        -->
        <div class="middlepart" style="display:<?php echo $doc->is_vip?'none':'block';?>;">
            <a class='downbtn' href="javascript:;"><i class="iconfont icon-xiazai19"></i>立即下载</a>
        </div>
        <!--
        <div class="middlepart puts"  style="display:<?php echo $doc->is_vip?'none':'block';?>;" >
            <div class="flexbetwen">
                <a class='downbtn psp1'>
                    <span class="price1">￥<?php echo $docConfig['old_price'];?></span>
                    <span class="dvip">下载文档</span>
                </a>
                <a class='vipfree_downbtn'>
                    <span class="price1">￥0.00</span>
                    <span class="dvip">VIP免费下载</span>
                </a>
            </div>
        </div>
        -->
    <?php }else{ ?>
        <!-- 普通付费 -->
        <?php if(($docConfig['if_pay_price']>0&&!$docConfig['iamvip'])||($docConfig['pay_price']>0&&$docConfig['iamvip'])){?>
        <div class="middlepart vips" style="display:<?php echo $doc->is_vip?'block':'none';?>;"  >
            <a class='vip_downbtn'>
                <span class="price1">￥<?php echo $docConfig['if_pay_price']?$docConfig['if_pay_price']:$docConfig['pay_price'];?><i>原价￥<?php echo $docConfig['old_price'];?></i></span>
                <span class="dvip">VIP优惠下载</span>
            </a>
        </div>
        <?php }else{ ?>
        <div class="middlepart" style="display:<?php echo $doc->is_vip?'block':'none';?>;">
            <a class='vipfree_downbtn' href="javascript:;"><i class="iconfont icon-xiazai19"></i>立即下载</a>
        </div>
        <?php }?>
        <div class="middlepart"  style="display:<?php echo $doc->is_vip?'none':'block';?>;">
            <a class='downbtn' href="javascript:;"><i class="iconfont icon-xiazai19"></i>立即下载</a>
        </div>
        <!--
        <div class="middlepart puts" style="display:<?php echo $doc->is_vip?'none':'block';?>;">
            <div class="flexbetwen">
                <a class='downbtn psp1'>
                    <span class="price1">￥<?php echo $docConfig['old_price'];?></span>
                    <span class="dvip">下载文档</span>
                </a>
                <a class='vip_downbtn'>
                    <span class="price1">￥<?php echo $docConfig['if_pay_price']?$docConfig['if_pay_price']:$docConfig['pay_price'];?></span>
                    <span class="dvip">VIP优惠下载</span>
                </a>
            </div>
        </div>
        -->
    <?php } } ?>
</div>