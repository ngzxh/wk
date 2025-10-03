<script>
var apiList = new Array();
apiList = ['onMenuShareTimeline','onMenuShareAppMessage','onMenuShareQQ','onMenuShareWeibo','onMenuShareQZone','startRecord','stopRecord','onVoiceRecordEnd','playVoice','pauseVoice','stopVoice','onVoicePlayEnd','uploadVoice','downloadVoice','chooseImage','previewImage','uploadImage','downloadImage','translateVoice','getNetworkType','openLocation','getLocation','hideOptionMenu','showOptionMenu','hideMenuItems','showMenuItems','hideAllNonBaseMenuItem','showAllNonBaseMenuItem','closeWindow','scanQRCode','chooseWXPay','openProductSpecificView','addCard','chooseCard','openCard'];
//配置
wx.config({
    appId: '<?php echo $apiInfo['appid'];?>', // 必填，公众号的唯一标识
    timestamp:<?php echo $apiInfo['timestamp'];?>, // 必填，生成签名的时间戳
    nonceStr: '<?php echo $apiInfo['noncestr'];?>', // 必填，生成签名的随机串
    signature: '<?php echo $apiInfo['signature'];?>',// 必填，签名，见附录1
    jsApiList: apiList // 必填，需要使用的JS接口列表，所有JS接口列表见附录2
});
//错误
wx.error(function(res){
    //console.log(res);
});
</script>