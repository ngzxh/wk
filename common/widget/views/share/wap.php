<?php
use app\assets\WapAsset;
use app\assets\PluginsAsset;
$asset = WapAsset::register($this);
$assetsUrl = $asset->baseUrl;
$pluginsAsset = PluginsAsset::register($this);
$pluginsUrl = $pluginsAsset->baseUrl;
?>
<script src="<?php echo $pluginsUrl;?>/clipboard/clipboard.min.js"></script>
<script src="<?php echo $pluginsUrl;?>/swiper/swiper.min.js"></script>
<link rel="stylesheet" href="<?php echo $pluginsUrl;?>/swiper/swiper.min.css"/>
<style>
/*弹出文档分享海报*/
.haibaoBlock{background:none;}
.haibaoBlock img.sharedocimg{width: 8rem;height: auto !important;margin-left: 50%;transform: translateX(-50%);}
.haibaoBlock p{height: 0.5rem;line-height: 0.5rem;margin-top:0.1rem;font-size:0.2rem;background:none;color:#fff;text-align:center;width: 100%;}
.haibaoBlock .close{position: absolute;right: 0rem;top: 0;width: 0.5rem !important;}
.share .close{position: absolute;right: 0.3rem;top: 0.3rem;width: 0.5rem !important;z-index:999;}
/*分销文档弹框*/
.commissiondoc .detail-share {
    position:relative;
    overflow:hidden;
    width:7.01rem;
    height:7.22rem;
}
.commissiondoc .detail-share #docshare_qrcode_img {
    margin:0 auto;
    margin-top:2.2rem;
    width:1.32rem;
    height:1.32rem;
    padding:0.08rem 0.08rem;
    border:1px solid #aaa;
}
.commissiondoc .detail-share #docshare_qrcode_img img {
    width:1.32rem;
}

.commissiondoc .detail-share .tip {
    margin:auto;
    margin-top:0.3rem;
    margin-right:1.2rem;
    width:5rem;
}
.commissiondoc .detail-share .tip span {
    color:#fa0000;
    font-weight:bolder;
}
.commissiondoc .detail-share .tip p {
    text-indent:0.24rem;
    line-height:0.24rem;
    text-align:center;
    font-size:0.2rem;
    font-weight:400;
    color:#111;
}

.commissiondoc .detail-share .copy {
    margin:auto;
    margin-top:1rem;
    width:4.4rem;
    min-height:0.01rem;
    height:auto;
    overflow:hidden;
}
.commissiondoc .detail-share .copy input {
    display:block;
    float:left;
    border:0;
    border-bottom-left-radius:0.05rem;
    border-top-left-radius:0.05rem;
    border-bottom-right-radius:0rem;
    border-top-right-radius:0rem;
    width:3rem;
    height:0.5rem;
    line-height:0.5rem;
    margin:0!important;
    font-size:0.2rem;
    font-weight:400;
    color:#111;
    background:#fff;
}
.commissiondoc .detail-share .copy button {
    display:block;
    float:left;
    width:1.3rem;
    height:0.5rem;
    line-height:0.5rem;
    padding:0 0.05rem;
    border:0;
    border-bottom-right-radius:0.05rem;
    border-top-right-radius:0.05rem;
    font-size:0.2rem;
    font-weight:400;
    color:#fff;
    background-color:#2878ff;
    text-align:center;
    cursor:pointer;
}
.commissiondoc .share-content .close-share {
    position:absolute;
    display:flex;
    flex-direction:row;
    align-items:center;
    justify-content:center;
    top:0.55rem;
    right:0.55rem;
    width:1rem;
    height:1rem;
    cursor:pointer;
    z-index:1000;
    box-sizing:border-box;
    -webkit-transition:all .2s ease;
    transition:all .2s ease;
}
.commissiondoc .share-content .close-share i {
    position:absolute;
    right:0.1rem;
    top:0.1rem;
    font-size:0.4rem;
    color:#ccc;
    cursor:pointer;
}

.share-content {
    position: relative;
    overflow: auto;
    background: url(<?php echo $assetsUrl;?>/images/share_bg.png) no-repeat;
    z-index: 999;
    width: 7rem;
    height: 7.22rem;
    background-size: cover;
}
#postercopy{display: flex;padding: 0.1rem;margin:0.5rem auto 0.1rem auto;}
#postercopy input{
    width:73%;
    height: 0.8rem;
    line-height: 0.8rem;
    background:#fff;
    border: 0;
    border-bottom-left-radius: 0.05rem;
    border-top-left-radius: 0.05rem;
    border-bottom-right-radius: 0;
    border-top-right-radius: 0;
    padding:0 0.1rem;
}
#postercopy button{
    width:27%;
    display: block;
    float: left;
    height: 0.8rem;
    line-height: 0.8rem;
    padding: 0 0.05rem;
    border: 0;
    border-bottom-right-radius: 0.05rem;
    border-top-right-radius:0.05rem;
    font-size: 0.25rem;
    font-weight: 400;
    color: #fff;
    background-color: #2878ff;
    text-align: center;
    cursor: pointer;
}
#sharepohot_box{
    width:100%;
    text-align: center;
    margin-top:0.6rem;
}
</style>

<div id="commonsharebox" style="display:none;">
    <div class="share">
        <img class="close" id="closeit" src="<?php echo $assetsUrl;?>/images/close.png">
        <div class="shacon">
            <div class="photos"  style="display:block;">
                <div id="sharepohot_box"><img class="potos" src="" id="comshareimg" /></div>
                <div id="postercopy" >
                    <input readonly="readonly" type="text" value="" id="postercopy_url">
                    <button type="button" class="postercopy_btn" id="postercopy_btn">复制分享链接</button>
                </div>
            </div>
            <div class="photor">
                <p>保存图片或复制链接，分享给朋友</p>
                <div class="swiper bannerlist2 ">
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
                        <div class="swiper-slide item postersel" data-type="4" >
                            <i class="iconfont icon-select-s"></i>
                            <img src="<?php echo getFileUrl(Yii::$app->controller->module->posterconfig['common4']);?>" >
                        </div>
                        <div class="swiper-slide item postersel" data-type="5" >
                            <i class="iconfont icon-select-s"></i>
                            <img src="<?php echo getFileUrl(Yii::$app->controller->module->posterconfig['common5']);?>" >
                        </div>
                    </div>
                    <!-- <div class="swiper-button-next b2next swiper-button-white"></div>
                    <div class="swiper-button-prev b2prev swiper-button-white"></div> -->
                </div>
            </div>
            <input type="hidden" id="share_url" value="">
        </div>
    </div>
</div>

<div id="commissiondoc_block" style="display:none">
    <div class="commissiondoc" id="commissiondoc_go" >
        <div class="share-content">
            <span class="close-share closehb_go"><i class="iconfont icon-close-line"></i></span>
            <div id="" class="share-layer" style="height: 6.22rem;">
                <div class="detail-share">
                    <div id="docshare_qrcode_img">
                        <img src="" style="display: block;"></div>
                        <div class="tip">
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
</div>



<script>
$(document).ready(function(){
    $(document).on("click", ".doshare", function(){
        var type = $(this).data('type');
        var commission = $(this).data('commission')==1?1:0;
        if(type=='doc')
        {
            var loading = showLoad('正在请求，请稍候...');
            var id = $(this).data('id');
            var url = $(this).data('url');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"share/sharedoc",
                data:{id:id,url:url,commission:commission},
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        if(commission)
                        {
                            var html = $('#commissiondoc_block').html();
                            html = html.replace('commissiondoc_go','commissiondoc');
                            html = html.replace('closehb_go','closehb_commission');

                        }
                        else
                        {
                            var html = '<div id="sharedoc" class="haibaoBlock"  ><img class="close" id="closehb" src="<?php echo $assetsUrl;?>/images/close.png"><form class="layui-form layui-form-pane" method="post"><img src="'+res.data.posterUrl+'" class="sharedocimg"><p>长按图片保存海报，分享给朋友</p></form></div>';
                        }

                        var hbindex = layer_mobile.open({
                            content:html,
                            shadeClose: true,
                            close: function(index){
                                layer_mobile.close(index);
                            }
                        });

                        if(commission) {
                            $('#commissiondoc').parents('.layui-m-layer_mobilechild').attr("style", "background:none;box-shadow:none;max-width:95%;");
                            $('#commissiondoc').parents('.layui-m-layer_mobilecont').attr("style", "padding:0;");
                            $('.closehb_commission').click(function () {
                                layer_mobile.close(hbindex);
                            })
                            $('#commissiondoc #docshare_qrcode_img img').attr('src', res.data.qrcodeImgUrl);
                            $('#commissiondoc #docdetail_share_url').val(res.data.title + '，下载地址：' + res.data.shareUrl);
                            $('#commissiondoc .btn_share_copy_url').click(function()
                            {
                                var content = $('#commissiondoc #docdetail_share_url').val();
                                var clipboard = new ClipboardJS("#commissiondoc .btn_share_copy_url", {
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
                                layer_mobile.closeAll();

                            })
                        }
                        else
                        {
                            $('#sharedoc').parents('.layui-m-layer_mobilechild').attr("style","background:none;box-shadow:none;max-width:90%;");
                            $('#closehb').click(function(){
                                layer_mobile.close(hbindex);
                            })

                        }

                    } else {
                        message(res.msg);
                    }
                }
            });


        }

        if(type=='common')
        {
            //只在分销时候判断是否登录，其他状态不限制
           /* if(!has_logined&&commission==1){
                window.location.href='<?php echo \app\common\components\SiteUrl::login(\app\common\components\SiteUrl::vip());?>';
                return;
            }*/
            if($('.vipbox').length>0)$('.vipbox').hide();
            $('#commonsharebox').toggle();
            $('.bottomnav').toggle();
            $('.login-item').toggle();
            var loading = showLoad('正在请求，请稍候...');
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
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        $('#comshareimg').attr('src',res.data.posterUrl);
                        $('#postercopy_url').val(res.data.adText);
                        $('.inviteBtn').hide();
                        new Swiper('.bannerlist2', {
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
                    } else {
                        message(res.msg);
                    }
                }
            });

        }

    })

    $(".postersel").click(function(){
        $('.postersel').removeClass('item1');
        $(this).addClass('item1');
        var type = $(this).data('type');
        var url =  $('#share_url').val();
        var loading = showLoad('正在请求，请稍候...');
        //提交
        $.ajax({
            type: "POST",
            url:api_url+"share/sharecom",
            data:{type:type,url:url},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                layer_mobile.close(loading);
                if (res.error == 0) {
                    $('#comshareimg').attr('src',res.data.posterUrl);
                    $('#postercopy_url').val(res.data.adText);
                    $('.inviteBtn').hide();
                } else {
                    message(res.msg);
                }
            }
        });
    })

    $('#closeit').click(function(){
        $('.inviteBtn').show();
        $('#commonsharebox').toggle();
        $('.bottomnav').toggle();
        $('.login-item').toggle();
        if($('.vipbox').length>0)$('.vipbox').show();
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
        $('#closeit').click();
        layer_mobile.closeAll();

    })

})

</script>