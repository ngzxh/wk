<?php
use app\common\components\SiteUrl;
use app\common\helpers\Identify;
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
$this->title = $title;
?>
<link rel="stylesheet" href="<?php echo $pluginsUrl;?>/swiper/swiper.min.css"/>
<div class="vip czzbi vipbox">
    <div class="vip-head gai">
        <?php if(Identify::hasLogined()){?>
        <!-- 已登录 -->
        <div class="uc-header">
            <div class="uc-header-left">
                <img class="onerror" src="<?php echo Yii::$app->controller->makeAvatar(Yii::$app->controller->userInfo['avatar'],120,120);?>">
                <div class="uc-usermsg">
                    <p><?php echo Yii::$app->controller->userInfo['nick_name'];?></p>
                    <?php if(Yii::$app->controller->userInfo['vip_name']){?>
                    <p><?php echo Yii::$app->controller->userInfo['vip_name'];?></p>
                    <?php }else{ ?>
                    <p style="color:#ffb44a;font-size:0.25rem;"><?php echo Yii::$app->controller->module->baseconfig['vipad']?Yii::$app->controller->module->baseconfig['vipad']:'开通会员享多种特权';?></p>
                    <?php }?>
                </div>
            </div>
            <div class="vip-entrance">
                <span class="iconfont icon-huiyuan2"></span>
            </div>
        </div>
        <?php }else{ ?>
        <!-- 未登录 -->
        <div class="uc-header" >
            <a href="<?php echo SiteUrl::loginhome(SiteUrl::vip());?>">
                <div class="uc-header-left">
                    <div class="iconfont icon-wode6 onerror"></div>
                    <div class="uc-usermsg">
                        <p>请登录</p>
                        <p style="color:#ffb44a;font-size:0.25rem;"><?php echo Yii::$app->controller->module->baseconfig['vipad']?Yii::$app->controller->module->baseconfig['vipad']:'开通会员享多种特权';?></p>
                    </div>
                </div>
            </a>
            <div class="vip-entrance">
                <span class="iconfont icon-huiyuan2"></span>
            </div>
        </div>
        <? }?>
    </div>
    <div class="privilege-container">
        <h2 class="ttp"><span>选择会员套餐</span></h2>
        <div class="banner2" >
            <div class="w830">
                <div class="swiper bannerlist2">
                    <div class="swiper-wrapper">
                        <?php
                        if(is_array($vipTypeList))foreach($vipTypeList as $vipType){
                                 $settings = string2array($vipType->settings);
                        ?>
                        <div class="swiper-slide item  vip-type <?php if($vipType->is_recommend){?> item1 <?php }?>"  data-vipdoc_download_num = "<?php echo $settings['vipdoc_download_num'];?>" data-vipfreedoc_download_num = "<?php echo $settings['vipfreedoc_download_num'];?>" data-freedoc_download_num = "<?php echo $settings['freedoc_download_num'];?>" data-doc_commission_level1_rate = "<?php echo $settings['doc_commission_level1_rate'];?>" data-doc_commission_level2_rate="<?php echo $settings['doc_commission_level2_rate'];?>" data-docvip_commission_level1_rate = "<?php echo $settings['docvip_commission_level1_rate'];?>" data-docvip_commission_level2_rate="<?php echo $settings['docvip_commission_level2_rate'];?>"  data-buy_doc_discount="<?php echo $settings['buy_doc_discount'];?>"  data-price="<?php echo $vipType->price;?>" data-old_price = "<?php echo $vipType->old_price;?>" data-months="<?php echo $vipType->months;?>" data-days = "<?php echo $vipType->days;?>" data-id="<?php echo $vipType->id;?>" data-forever="<?php echo intval($vipType->forever);?>">
                            <?php if($vipType->is_recommend||!empty($vipType->ad_title)){?>
                            <div class="tips hei"><?php echo $vipType->is_recommend?($vipType->ad_title?$vipType->ad_title:'官方推荐'):$vipType->ad_title;?></div>
                            <?php }?>
                            <div class="month"><?php echo $vipType->title;?></div>
                            <div class="price"><i>￥</i><?php echo $vipType->price;?></div>
                            <div class="price1"><?php echo $vipType->old_price;?>元</div>
                        </div>
                        <?php }?>
                    </div>
                    <!-- <div class="swiper-button-next b2next swiper-button-white"></div>
                    <div class="swiper-button-prev b2prev swiper-button-white"></div> -->
                </div>
            </div>
            <div class="totall">已有<b><?php echo $vipNum;?></b>人开通会员</div>
        </div>
        <?php if(!empty($latestInfo)){ ?>
        <div class="viplog">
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
        <?php }?>
        <div class="cznum ">
            <form id="payform" class="layui-form layui-form-pane" onsubmit="return false;" method="post">
                <?= \app\common\widget\PayWidget::widget(['act'=>'buyvip','return_url'=>Yii::$app->request->get(Yii::$app->params['referPageName'])?Yii::$app->request->get(Yii::$app->params['referPageName']):SiteUrl::vip()]) ?>
                <?php if(Identify::hasLogined()){?>
                <div class="payment-btn" id="dopay_btn">
                    <span>立即开通</span>
                </div>
                <?php }else{ ?>
                <div class="payment-btn" onclick="window.location.href='<?php echo SiteUrl::loginhome(SiteUrl::vip());?>'">
                    <span>立即开通</span>
                </div>
                <?php }?>
                <div class="layui-form-item agrees">
                    <input type="checkbox" id="rule" lay-skin="primary" title="已阅读并同意" checked="checked">
                    <a href="javascript:;" id="agreements">《<?php echo $agreements->title;?>》</a>
                </div>
            </form>
        </div>
    </div>
    <div class="privilege-container mt2">
        <h2><span>会员专属六大特权</span></h2>
        <div class="tipps">开通<?php echo Yii::$app->controller->module->baseconfig['viptit'];?>  海量精品免费下载</div>
        <?php
        $this->beginContent('@app/themes/'.Yii::$app->controller->module->baseconfig['theme'].'/h5/views/layouts/_viprights.php');$this->endContent();
        ?>
    </div>
</div>
<?php
//开启了海报，显示分享图标
if(Yii::$app->controller->module->posterconfig['on']||Yii::$app->controller->module->commissionconfig['on']){ ?>
<div class="posterBtnBlock doshare" data-type="common" data-url="<?php echo $shareUrl;?>" data-commission="<?php echo Yii::$app->controller->module->commissionconfig['on']?'1':'0';?>" style="z-index:999" >
    <div class="inviteBtn">
        <i class="iconfont icon-ico2"></i><p class="btntxt"><?php echo Yii::$app->controller->module->commissionconfig['on']?'分享':'分享';?></p>
    </div>
</div>
<?php }?>

<div style="height: 1rem;"></div>
<script src="<?php echo $pluginsUrl;?>/swiper/swiper.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/superslide/jquery.SuperSlide.2.1.3.js"></script>
<script>
var agreements = {title:'<?php echo $agreements->title;?>',content:'<?php echo $agreements->content;?>'};
$(document).ready(function(){
    var bSwiper = new Swiper('.bannerlist2', {
        nextButton: '.b2next',
        prevButton: '.b2prev',
        pagination: '.b2page',
        spaceBetween: 15,
        //loop: true,
        slidesPerView: 'auto',
        loopedSlides: 4,
        // grabCursor: true,
        paginationClickable: true,
        preloadImages: false
        //loop: true,
        // Enable lazy loading
        // lazyLoading: true
    });
    //VIP套餐切换
    $(".vip-type").click(function(){
        $("#vipdoc_download_num").text($(this).data('vipdoc_download_num')>0?$(this).data('vipdoc_download_num'):'无限');
        $("#vipfreedoc_download_num").text($(this).data('vipfreedoc_download_num')>0?$(this).data('vipfreedoc_download_num'):'无限');
        $("#freedoc_download_num").text($(this).data('freedoc_download_num')>0?$(this).data('freedoc_download_num'):'无限');
        $("#buy_doc_discount").text(parseFloat($(this).data('buy_doc_discount')/10));
        if($(this).data('buy_doc_discount')==100)
        {
            $("#buy_doc_discount").text('无优惠');
            $('#zhetxt').hide();
        }
        else if($(this).data('buy_doc_discount')==0)
        {
            $("#buy_doc_discount").text('免费');
            $('#zhetxt').hide();
        }
        else
        {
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
        }
        else
        {
            $('#discount_price').val(0);
        }
        $('.vip-type').removeClass('item1');
        $(this).addClass('item1');
    })

    $(".vip-type.item1").trigger('click');

    //用户协议
    $(document).on("click", "#agreements", function(){
        var index = layer_mobile.open({
            title:agreements.title,
            content: '<div style="text-align:left">'+agreements.content+'</div>',
            btn: ['我已知晓']
        });
        $('#layui-m-layer_mobile'+index).addClass('bigcontentbox');
    })
    jQuery(".userbox").slide({titCell:".hd ul",mainCell:".bd ul",autoPage:true,effect:"topLoop",autoPlay:true,vis:5});
})
</script>