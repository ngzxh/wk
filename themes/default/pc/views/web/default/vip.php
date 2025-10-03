<?php
use app\common\components\SiteUrl;
use app\assets\PcAsset;
use app\assets\PluginsAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
?>
<style>
.vip-rights-item .assets-tipbox.tt1 {
    position: absolute;
    top: 0px;
    right: 10px;
}
.vip-rights-item .icon-wenxintishi {
    font-size: 14px !important;
    margin-left: 5px;
    color: #dc800d;
    cursor: pointer;
}
.shareviptip{padding:20px;}
.shareviptip blockquote{
    padding: 12px 0px 12px 0px;
    margin: 14px 0 22px 0;
    border-left: none;
    color: #999;
    font-size:14px;
}
.shareviptip .red{
    color: #ff0000;
}
</style>
<?php $this->registerCssFile($assetsUrl.'/css/index.css');?>
<!-- vip -->
<div class="vip-banner">
    <h1>开通<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>  海量精品免费下载</h1>
    <div>VIP专享文档下载  丨 海量精选文档免费下载  丨  急速下载特权   丨  1v1专属客服</div>
</div>
<div class="vippay wd126">
    <div class="vip-type-box">
        <div class="vip-type-list">
            <?php if(is_array($vipTypeList))foreach($vipTypeList as $vipType){
                    $settings = string2array($vipType->settings);
            ?>
            <div class="vip-type   <?php if($vipType->is_recommend){?> payactive <?php }?>" data-vipdoc_download_num = "<?php echo $settings['vipdoc_download_num'];?>" data-vipfreedoc_download_num = "<?php echo $settings['vipfreedoc_download_num'];?>" data-freedoc_download_num = "<?php echo $settings['freedoc_download_num'];?>" data-doc_commission_level1_rate = "<?php echo $settings['doc_commission_level1_rate'];?>" data-doc_commission_level2_rate="<?php echo $settings['doc_commission_level2_rate'];?>" data-docvip_commission_level1_rate = "<?php echo $settings['docvip_commission_level1_rate'];?>" data-docvip_commission_level2_rate="<?php echo $settings['docvip_commission_level2_rate'];?>"  data-buy_doc_discount="<?php echo $settings['buy_doc_discount'];?>"  data-price="<?php echo $vipType->price;?>" data-old_price = "<?php echo $vipType->old_price;?>" data-months="<?php echo $vipType->months;?>" data-days = "<?php echo $vipType->days;?>" data-id="<?php echo $vipType->id;?>" data-forever="<?php echo intval($vipType->forever);?>" >
                <div class="vip-type-left ">
                    <span class="month-unit "><?php echo $vipType->title;?></span>
                </div>
                <div class="vip-type-right">
                    <div class="vip-price-box ">
                        <span>￥</span>
                        <span class="vip-price"><?php echo $vipType->price;?></span>
                    </div>
                    <p class="vip-price-del ">￥<?php echo $vipType->old_price;?></p>
                </div>
                <i class="iconfont icon-xuanzhong_youxiajiaobiao"></i>
                <?php if($vipType->is_recommend||!empty($vipType->ad_title)){?>
                <div class="vip-tip"><?php echo $vipType->is_recommend?($vipType->ad_title?$vipType->ad_title:'官方推荐'):$vipType->ad_title;?></div>
                <?php }?>
            </div>
            <?php }?>
        </div>
        <!-- vip特权力-->
        <div class="vip-rights-box">
            <div class="vip-rights-title"><span><?php echo Yii::$app->controller->module->baseconfig['viptit'];?>特权</span></div>
            <div class="vip-rights-content flexbetwen">
                <div class="vip-rights-item">
                    <div class="iconfont icon-xiazai- vip-rights-icon1"></div>
                    <div class="vip-rights-tip">
                        <p><span id="vipdoc_download_num"><?php echo $selSettings['vipdoc_download_num']>0?$selSettings['vipdoc_download_num']:'无限';?></span>次</p>
                        <p>VIP专享<?php echo Yii::$app->controller->module->docconfig['docname']; ?>下载</p>
                    </div>
                </div>

                <div class="vip-rights-item">
                    <div class="iconfont icon-xiazai2 vip-rights-icon1"></div>
                    <div class="vip-rights-tip">
                        <p><span id="vipfreedoc_download_num"><?php
echo $selSettings['vipfreedoc_download_num']>0?$selSettings['vipfreedoc_download_num']:'无限';?></span>次</p>
                        <p>VIP免费<?php echo Yii::$app->controller->module->docconfig['docname']; ?>下载</p>
                    </div>
                </div>

                <div class="vip-rights-item">
                    <div class="iconfont icon-mianfeishiyong vip-rights-icon1"></div>
                    <div class="vip-rights-tip">
                        <p ><span id="freedoc_download_num"><?php echo $selSettings['freedoc_download_num']>0?$selSettings['freedoc_download_num']:'无限';?></span>次</p>
                        <p>免费<?php echo Yii::$app->controller->module->docconfig['docname']; ?>下载</p>
                    </div>
                </div>

                <div class="vip-rights-item">
                    <div class="iconfont icon-tubiao_youhuizhekou vip-rights-icon1"></div>
                    <div class="vip-rights-tip">
                        <p><span id="buy_doc_discount"><?php echo $selSettings['buy_doc_discount']==100?'无':($selSettings['buy_doc_discount']>0?($selSettings['buy_doc_discount']/10):'');?></span><span id="zhetxt" <?php if($selSettings['buy_doc_discount']==100||$selSettings['buy_doc_discount']==0){ ?>style="display:none" <?php }?>>折</span><span id="discount_all_text"><?php echo $selSettings['buy_doc_discount']==0?'免费':'优惠';?></span></p>
                        <p>付费<?php echo Yii::$app->controller->module->docconfig['docname']; ?>专享折扣</p>
                    </div>
                </div>
                <div class="vip-rights-item">
                    <div class="iconfont icon-shijian6 vip-rights-icon1"></div>
                    <div class="vip-rights-tip">
                        <p id="valid_time">
                            <span id="months"><?php echo $selVipType->months;?></span><span id="month_unit">个月</span>
                        </p>
                        <p>会员有效期限</p>
                    </div>
                </div>
                <?php if(!Yii::$app->controller->module->commissionconfig['on']){ ?>
                <div class="vip-rights-item" style="border-right: none">
                    <div class="iconfont icon-kefu5 vip-rights-icon1"></div>
                    <div class="vip-rights-tip">
                        <p>专属客服</p>
                        <p>一对一沟通 售后无忧</p>
                    </div>
                </div>
                <?php }else{ ?>
                <div class="vip-rights-item" style="border-right: none;position:relative;">
                    <div class="iconfont icon-zhuanqian vip-rights-icon1"></div>
                    <span class="assets-tipbox tt1">
                        <span class="iconfont icon-wenxintishi" id="vipshare_tip"></span>
                    </span>
                    <div class="vip-rights-tip">
                        <p>分销赚钱</p>
                        <p>分享平台,赚取佣金</p>
                    </div>
                </div>
                <?php }?>
            </div>
        </div>
        <div id="shareviptip" class="shareviptip" style="display:none;">
            <blockquote>
                <b style="font-weight: bold;color:#333;">分销规则：</b><br>
                点击右侧<span class="red">"分享"</span>按钮，转发海报给你的好友，好友通过海报进入平台，购买<?php echo Yii::$app->controller->module->docconfig['docname']; ?>或者开通<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>，您都可以获得分成<br>
                <?php echo Yii::$app->controller->module->docconfig['docname']; ?>订单一级分销返佣
                <span class="red" id="doc_commission_level1_rate"><?php echo $selSettings['doc_commission_level1_rate'];?>%</span>
                ，<?php echo Yii::$app->controller->module->docconfig['docname']; ?>订单二级分销返佣
                <span class="red" id="doc_commission_level2_rate"><?php echo $selSettings['doc_commission_level2_rate'];?>%</span><br>
                <?php echo Yii::$app->controller->module->baseconfig['viptit'];?>订单一级分销返佣
                <span class="red" id="docvip_commission_level1_rate"><?php echo $selSettings['docvip_commission_level1_rate'];?>%</span>
                ，<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>订单二级分销返佣
                <span class="red" id="docvip_commission_level2_rate"><?php echo $selSettings['docvip_commission_level2_rate'];?>%</span><br>佣金为订单成交额*返佣比例<br>详细规则请查看
                <a href="<?php echo SiteUrl::page(getSysconfigValue('vip_agreements'));?>" target="_blank">《<?php echo Yii::$app->controller->module->baseconfig['brand'];?>会员服务协议》</a>
            </blockquote>
        </div>

        <div class="vip-payment">
            <div class="paymain flexbetwen astart">
                <?= \app\common\widget\PayWidget::widget(['act'=>'buyvip','return_url'=>SiteUrl::myorder()]) ?>
                <div class="payconr">
                    <div class="userbox">
                        <div class="bd">
                            <ul class="userlist">
                                <?php if(is_array($latestInfo))foreach($latestInfo as $info){?>
                                <li>
                                    <div class="loglistl">
                                        <img src="<?php echo $info['avatar'];?>" />
                                    </div>
                                    <div class="loglistr">
                                        <span class="auther1"><?php echo $info['nick_name'];?></span>
                                        <span class="auther"><?php echo $info['create_time'];?></span>
                                        <span class="time">开通了<?php echo $info['vip_title'];?> <?php echo $info['diccount_price'];?></span>
                                    </div>
                                </li>
                                <?php }?>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo $pluginsUrl;?>/superslide/jquery.SuperSlide.2.1.3.js"></script>
<script>
    $(function(){
        //VIP级别切换
        $(".vip-type").click(function(){
            $("#vipdoc_download_num").text($(this).data('vipdoc_download_num')>0?$(this).data('vipdoc_download_num'):'无限');
            $("#vipfreedoc_download_num").text($(this).data('vipfreedoc_download_num')>0?$(this).data('vipfreedoc_download_num'):'无限');
            $("#freedoc_download_num").text($(this).data('freedoc_download_num')>0?$(this).data('freedoc_download_num'):'无限');
            $("#buy_doc_discount").text(parseFloat($(this).data('buy_doc_discount')/10));
            if($(this).data('buy_doc_discount')==100)
            {
                $("#buy_doc_discount").text('无');
                $('#zhetxt').hide();
                $('#discount_all_text').text('优惠')
            }
            else if($(this).data('buy_doc_discount')==0)
            {
                $("#buy_doc_discount").text('');
                $('#zhetxt').hide();
                $('#discount_all_text').text('免费')
            }
            else
            {
                $('#discount_all_text').text('优惠');
                $('#zhetxt').show();
            }
            if($(this).data('forever')==1)
            {
                $("#months").text('永久');
                $("#month_unit").hide();
            }
            else
            {
                $("#months").text($(this).data('months'));
                $("#month_unit").show();
            }

            $("#doc_commission_level1_rate").text($(this).data('doc_commission_level1_rate')+'%');
            $("#doc_commission_level2_rate").text($(this).data('doc_commission_level2_rate')+'%');
            $("#docvip_commission_level1_rate").text($(this).data('docvip_commission_level1_rate')+'%');
            $("#docvip_commission_level2_rate").text($(this).data('docvip_commission_level2_rate')+'%');
            $('#price').text($(this).data('price'));
            $('#vip_type').val($(this).data('id'));
            $('#total_price').val($(this).data('price'));
            if($(this).data('old_price')-$(this).data('price')>0){
                $('#discount_price').val($(this).data('old_price')-$(this).data('price'));
                $('#cutmoney').text($(this).data('old_price')-$(this).data('price'));
                $('#discount_tips').show();
            }
            else
            {
                $('#discount_price').val(0);
                $('#cutmoney').text(0);
                $('#discount_tips').hide();
            }
            $('.vip-type').removeClass('payactive');
            $(this).addClass('payactive');
            refreshVipPayCode();
        })
        //支付方式切换
        $('.paymethod-item').click(function(){
            $('.paymethod-item').removeClass('active');
            $(this).addClass('active');
            refreshVipPayCode();
        })
        $(".vip-type.payactive").trigger('click');
        jQuery(".userbox").slide({titCell:".hd ul",mainCell:".bd ul",autoPage:true,effect:"topLoop",autoPlay:true,vis:5});
        $('#vipshare_tip').click(function(){
            layer.open({
                type: 1,
                closeBtn: 1,
                title: '',
                content: $('#shareviptip'),
                area: ['385px', '360px']
            });
        })
    })
</script>