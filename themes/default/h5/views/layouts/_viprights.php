<?php
$selSettings = $this->params['selSettings'];
$selVipType = $this->params['selVipType'];
?>
<div class="vipmain flexbetwen">
    <div class="item">
        <span class="iconfont icon-xiazai-wenjianxiazai-13 vip-rights-icon1"></span>
        <span><b><em id="vipdoc_download_num"><?php echo $selSettings['vipdoc_download_num']>0?$selSettings['vipdoc_download_num']:'无限';?></em>次</b>VIP专享<?php echo Yii::$app->controller->module->docconfig['docname']; ?>下载</span>
    </div>
    <div class="item">
        <span class="iconfont icon-xiazai12 vip-rights-icon1"></span>
        <span><b><em id="vipfreedoc_download_num"><?php echo $selSettings['vipfreedoc_download_num']>0?$selSettings['vipfreedoc_download_num']:'无限';?></em>次</b>VIP免费<?php echo Yii::$app->controller->module->docconfig['docname']; ?>下载</span>
    </div>
    <div class="item">
        <span class="iconfont icon-mianfei1 vip-rights-icon1"></span>
        <span><b><em id="freedoc_download_num"><?php echo $selSettings['freedoc_download_num']>0?$selSettings['freedoc_download_num']:'无限';?></em>次</b>免费<?php echo Yii::$app->controller->module->docconfig['docname']; ?>下载</span>
    </div>
    <div class="item">
        <span class="iconfont icon-tubiao_youhuizhekou vip-rights-icon1"></span>
        <span><b><em id="buy_doc_discount"><?php echo $selSettings['buy_doc_discount']==100?'无优惠':($selSettings['buy_doc_discount']==0?'免费':($selSettings['buy_doc_discount']/10));?></em><em id="zhetxt" <?php if($selSettings['buy_doc_discount']==0||$selSettings['buy_doc_discount']==100){ ?>style="display:none" <?php }?>>折</em></b>付费<?php echo Yii::$app->controller->module->docconfig['docname']; ?>专享折扣</span>
    </div>
    <div class="item">
        <span class="iconfont icon-shijian6 vip-rights-icon1"></span>
        <span><b id="valid_time"><em id="months"><?php echo $selVipType->months;?></em><em id="month_unit">个月</em></b>会员有效期限</span>
    </div>
    <div class="item">
        <span class="iconfont icon-kefu5 vip-rights-icon1"></span>
        <span><b>专属客服</b>一对一沟通</span>
    </div>
    <?php if(Yii::$app->controller->module->commissionconfig['on']){?>
        <div class="item">
            <span class="iconfont iconfont icon-ico2 vip-rights-icon1"></span>
            <span><b>分销返佣</b>分享海报赚取收益</span>
        </div>
        <div class="item">
            <span class="iconfont icon-jiangbei vip-rights-icon1"></span>
            <span><b id="doc_commission_level1_rate"><?php echo $selSettings['doc_commission_level1_rate'];?>%</b>一级分销返佣</span>
        </div>
        <div class="item">
            <span class="iconfont icon-medal vip-rights-icon1"></span>
            <span><b id="doc_commission_level2_rate"><?php echo $selSettings['doc_commission_level2_rate'];?>%</b>二级分销返佣</span>
        </div>
    <?php }?>
</div>