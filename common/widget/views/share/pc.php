<?php
use app\assets\PcAsset;
use app\assets\PluginsAsset;
$asset = PcAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<script src="<?php echo $pluginsUrl;?>/clipboard/clipboard.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/swiper/swiper.min.js"></script>
<link rel="stylesheet" href="<?php echo $pluginsUrl;?>/swiper/swiper.min.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo $assetsUrl;?>/css/user.css" />
<style>
#postercopy{display: flex;padding: 10px;margin: 10px;}
#postercopy input{
    width:73%;
    height: 36px;
    line-height: 36px;
    background:#fff;
    border: 0;
    border-bottom-left-radius: 5px;
    border-top-left-radius: 5px;
    border-bottom-right-radius: 0;
    border-top-right-radius: 0;
    padding:0 10px;
}
#postercopy button{
    width:27%;
    height: 36px;
    line-height: 36px;
    display: block;
    float: left;
    padding: 0 5px;
    border: 0;
    border-bottom-right-radius: 5px;
    border-top-right-radius: 5px;
    font-size: 12px;
    font-weight: 400;
    color: #fff;
    background-color: #2878ff;
    text-align: center;
    cursor: pointer;
}
#sharepohot_box{width:100%;text-align: center;margin-top: 30px;}
.sharedoc{height:560px !important;}
.sharedoc .photos{height:92% !important;}
.share-content {
    position: relative;
    overflow: auto;
    background: url(<?php echo $assetsUrl;?>/images/share_bg.png) no-repeat;
    z-index: 999;
    width: 602px;
    height: 622px
}
/* 设置layer背景透明 */
.shadows{background-color: transparent !important;box-shadow: 0 0 0 rgba(0,0,0,0) !important;}
.commissiondoc .detail-share {
    position: relative;
    overflow: hidden;
    width: 601px;
    height: 622px
}

.commissiondoc .detail-share #docshare_qrcode_img {
    margin: 0 auto;
    margin-top: 190px;
    width: 132px;
    height: 132px;
    padding: 8px 8px;
    border: 1px solid #aaa
}

.commissiondoc .detail-share #docshare_qrcode_img img {
    width: 132px
}

.commissiondoc .detail-share #docshare_qrcode_img table {
    width: 132px;
    height: 132px
}

.commissiondoc .detail-share #docshare_qrcode_img {
    margin: 0 auto;
    margin-top: 190px;
    width: 132px;
    height: 132px;
    padding: 8px 8px;
    border: 1px solid #aaa
}

.commissiondoc .detail-share .tip {
    margin: auto;
    margin-top: 30px;
    margin-right: 120px;
    width: 374px
}

.commissiondoc .detail-share .tip span {
    color: #fa0000;
    font-weight: bolder
}

.commissiondoc .detail-share .tip p {
    text-indent: 24px;
    line-height: 24px;
    text-align: center;
    font-size: 14px;
    font-weight: 400;
    color: #111
}

.commissiondoc .detail-share .copy {
    margin: auto;
    margin-top: 88px;
    width: 382px;
    min-height: 1px;
    height: auto;
    overflow: hidden
}

.commissiondoc .detail-share .copy input {
    display: block;
    float: left;
    border: 0;
    border-bottom-left-radius: 5px;
    border-top-left-radius: 5px;
    width: 272px;
    height: 36px;
    line-height: 36px;
    margin: 0!important;
    font-size: 12px;
    font-weight: 400;
    color: #111;
    background: #fff;
}

.commissiondoc .detail-share .copy button {
    display: block;
    float: left;
    height: 36px;
    line-height: 36px;
    padding: 0 5px;
    border: 0;
    border-bottom-right-radius: 5px;
    border-top-right-radius: 5px;
    font-size: 14px;
    font-weight: 400;
    color: #fff;
    background-color: #2878ff;
    text-align: center;
    cursor: pointer
}
.commissiondoc .share-content .close-share{
    position: absolute;

    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    position: absolute;
    top: 95px;
    right: 95px;
    width: 30px;
    height: 30px;
    cursor: pointer;
    z-index: 1000;
    box-sizing: border-box;
    -webkit-transition: all .2s ease;
    transition: all .2s ease;
}
.commissiondoc .share-content .close-share i {
    position: absolute;
    right: 10px;
    top: 10px;
    font-size: 15px;
    color: #ccc;
    cursor: pointer;
}
</style>
<!--弹出海报-->
<div class="shacon" id="sharedoc" style="display:none;height:560px;">
    <div class="sharedoc">
        <div class="photos">
            <img class="potos" src="" id="docshareimg" style="width:auto !important;height:85%;"/>
        </div>
        <div class="photor">
            <p>保存海报，分享给朋友</p>
        </div>
    </div>
</div>

<div class="commissiondoc" id="commissiondoc" style="display:none;">
    <div class="share-content">
        <span class="close-share"><i class="iconfont icon-close-line"></i></span>
        <div id="" class="share-layer" style="height: 622px;">
            <div class="detail-share">
                <div id="docshare_qrcode_img">
                    <img src="" style="display: block;"></div><div class="tip">
                    <p><span class="weight-span">分享<?php echo Yii::$app->controller->module->docconfig['docname'];?>可以赚钱啦！</span>分享本<?php echo Yii::$app->controller->module->docconfig['docname'];?>到各个平台</p>
                    <p>用户通过您的分享链接下载本<?php echo Yii::$app->controller->module->docconfig['docname'];?>，每次您将获得本<?php echo Yii::$app->controller->module->docconfig['docname'];?></p>
                    <p>实际成交价格<span><?php echo $vipcommissionConfig?$vipcommissionConfig['doc_commission_level1_rate']:Yii::$app->controller->module->commissionconfig['doc_commission_level1_rate'];?>%</span>的收益分成。</p>
                </div>
                <div class="copy">
                    <input id="docdetail_share_url" readonly="readonly" type="text" value="">
                    <button type="button" class="btn_share_copy_url" >复制分享链接</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="shacon" id="sharecommon" style="display:none;">
    <div class="photos" style="display:block;">
        <div id="sharepohot_box"> <img class="potos" src="" id="comshareimg" /></div>
        <div id="postercopy" >
            <input readonly="readonly" type="text" value="" id="postercopy_url">
            <button type="button" class="postercopy_btn" id="postercopy_btn">复制分享链接</button>
        </div>
    </div>

    <div class="photor">
        <p>保存图片或复制链接，分享给朋友</p>
        <div class="swiper sharebao" style="margin-top:6px;">
            <div class="swiper-wrapper">
                <div class="swiper-slide item item1 postersel" data-type="1">
                    <i class="iconfont icon-select-s"></i>
                    <img src="<?php echo getFileUrl(Yii::$app->controller->module->posterconfig['common1']);?>" >
                </div>
                <div class="swiper-slide item postersel" data-type="2">
                    <i class="iconfont icon-select-s"></i>
                    <img src="<?php echo getFileUrl(Yii::$app->controller->module->posterconfig['common2']);?>" >
                </div>
                <div class="swiper-slide item postersel" data-type="3">
                    <i class="iconfont icon-select-s"></i>
                    <img src="<?php echo getFileUrl(Yii::$app->controller->module->posterconfig['common3']);?>" >
                </div>
                <div class="swiper-slide item postersel" data-type="4">
                    <i class="iconfont icon-select-s"></i>
                    <img src="<?php echo getFileUrl(Yii::$app->controller->module->posterconfig['common4']);?>" >
                </div>
                <div class="swiper-slide item postersel" data-type="5">
                    <i class="iconfont icon-select-s"></i>
                    <img src="<?php echo getFileUrl(Yii::$app->controller->module->posterconfig['common5']);?>" >
                </div>
            </div>
            <div class="swiper-button-next b5next swiper-button-white"></div>
            <div class="swiper-button-prev b6prev swiper-button-white"></div>
        </div>
    </div>
    <input type="hidden" id="share_url" value="">
</div>
<script>
$(document).ready(function(){

    //海报选择
    function mySwiper(){
        var mySwiper = new Swiper ('.sharebao', {
            nextButton: '.b5next',
            prevButton: '.b6prev',
            loop: false,
            observer: true,
            observerParents: true,
            slidesPerView: 'auto',
            loopedSlides: 4,
            // slidesPerView:3,
            // slidesPerGroup : 3,
            onSlideChangeEnd: function(swiper){
                swiper.update(); //swiper更新
            }
        })
    }


    $(document).on("click", ".doshare", function(){

        var type = $(this).data('type');
        var commission = $(this).data('commission')==1?1:0;

        if(type=='doc')
        {
            //如果是分销,验证登录
            if(commission==1)
            {
                if(!has_logined)
                {
                    layer.closeAll();
                    popLogin();
                    return;
                }
            }

            var loading = commonLoading();
            var id = $(this).data('id');
            var url = $(this).data('url');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"share/sharedoc",
                data:{id:id,url:url,commission:commission},
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if (res.error == 0) {

                        if(commission==0)
                        {
                            $('#docshareimg').attr('src',res.data.posterUrl);
                            layer.open({
                                type: 1,
                                closeBtn: 1,
                                title: '',
                                content: $('#sharedoc'),
                                area: ['385px', '560px']
                            });
                        }
                        else
                        {
                            $('#docshare_qrcode_img img').attr('src',res.data.qrcodeImgUrl);
                            $('#docdetail_share_url').val(res.data.title+'，下载地址：'+res.data.shareUrl);
                            layer.open({
                                type: 1,
                                closeBtn: 0,
                                title: '',
                                content: $('#commissiondoc'),
                                area: ['602px', '622px'],
                                skin: 'shadows',
                            });
                        }


                    } else {
                        message(res.msg);
                    }
                }
            });

        }

        if(type=='common')
        {
            if(!has_logined&&commission==1)
            {
                popLogin();
                return;
            }
            var loading = commonLoading();
            var url = $(this).data('url');
            var type = 1;
            $('#share_url').val(url);
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"share/sharecom",
                data:{type:type,url:url},
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if (res.error == 0) {
                        $('#comshareimg').attr('src',res.data.posterUrl);
                        $('#postercopy_url').val(res.data.adText);
                        layer.open({
                            type: 1,
                            closeBtn: 1,
                            title: '',
                            content: $('#sharecommon'),
                            area: ['385px', '600px']
                        });
                        mySwiper();
                    } else {
                        message(res.msg);
                    }
                }
            });
        }

    })

    $(".postersel").click(function(){
        var loading = commonLoading();
        $('.postersel').removeClass('item1');
        $(this).addClass('item1');
        var type = $(this).data('type');
        var url =  $('#share_url').val();
        //提交
        $.ajax({
            type: "POST",
            url:api_url+"share/sharecom",
            data:{type:type,url:url},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                layer.close(loading);
                if (res.error == 0) {
                    $('#comshareimg').attr('src',res.data.posterUrl);
                    $('#postercopy_url').val(res.data.adText);
                } else {
                    message(res.msg);
                }
            }
        });


    })

    $('.close-share').click(function(){
        layer.closeAll();
    })

    $('.btn_share_copy_url').click(function()
    {
        var content = $('#docdetail_share_url').val();
        var clipboard = new ClipboardJS(".btn_share_copy_url", {
            text: function() {
                return content;
            }
        });
        clipboard.on('success', function(e) {
            message('已复制成功啦，赶快分享给好朋友吧~~ ')
        });
        clipboard.on('error', function(e) {
            message('您的浏览器可能不支持，请手动复制~~ ')
        });
        layer.closeAll();

    })

    $('#postercopy_btn').click(function()
    {
        var content = $('#postercopy_url').val();
        var clipboard = new ClipboardJS("#postercopy_btn", {
            text: function() {
                return content;
            }
        });
        clipboard.on('success', function(e) {
            message('已复制成功啦，赶快分享给好朋友吧~~ ')
        });
        clipboard.on('error', function(e) {
            message('您的浏览器可能不支持，请手动复制~~ ')
        });
        layer.closeAll();

    })
})
</script>