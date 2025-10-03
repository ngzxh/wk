var downpop = null;
$('.doc').each(function () {
    $(this).find('.sort a').eq(0).addClass('active');
    $(this).find('.hover_content .hover_pane').eq(0).show().siblings().hide();
    $(this).find('.sort a').each(function () {
        $(this).click(function () {
            var index = $(this).index();
            $(this).addClass("active").siblings().removeClass("active");
            $(this).parents('.doc').find('.hover_content .hover_pane').eq(index).show().siblings().hide();
        });
    })
});

$(document).on("click", ".downbtn", function(){
    //如果系统强制要求登录后下载
    if(logindown==1&&!has_logined)
    {
        layer.close(downpop);
        popLogin();
        return;
    }
    //如果具备直接下载权限
    if(docConfig.hasRights)
    {
        doDirectDown();
        return;
    }
    //如果文档VIP专享
    if(docConfig.is_vip)
    {
        if(!has_logined)
        {
            layer.close(downpop);
            popLogin();
            return;
        }
        else if(!docConfig.iamvip)
        {
            /*layer.confirm('您还不是VIP，前往开通VIP', {
             btn: ['确定','取消'] //按钮
             }, function(){
             window.location.href = vipUrl;
             }, function(){
             });*/
            messageGoto('您还不是'+vipName+'，前往开通',vipUrl,2000);
            return;
        }

    }

    //免费文档
    if(docConfig.realfree==1)
    {
        downpop = layer.open({
            type: 1,
            closeBtn: 1,
            title: '',
            content: $('#freedown_box'),
            area: ['710px', 'auto']
        });
        if($('#freedown_code').length>0)refreshFreedownCode();
    }
    else
    {
        downpop = layer.open({
            type: 1,
            closeBtn: 1,
            title: '',
            content: $('#fee_downbox'),
            area: ['710px', 'auto']
        });
        if($('#buydocma').length>0)refreshAllCode();
    }

})
$(document).on("click", ".vipfree_downbtn", function(){

    if(!has_logined)
    {
        layer.close(downpop);
        popLogin();
        return;
    }
    else
    {
        if(!docConfig.iamvip)
        {
            /* layer.confirm('您还不是VIP，前往开通VIP', {
             btn: ['确定','取消'] //按钮
             }, function(){
             window.location.href = vipUrl;
             }, function(){
             });*/
            messageGoto('您还不是'+vipName+'，前往开通',vipUrl,2000);
            return;
        }
    }
    //如果具备直接下载权限
    if(docConfig.hasRights||docConfig.vipfreeDown)
    {
        doDirectDown();
        return;
    }
})


//账号下载免费文档
$(document).on("click", ".freedownload", function(){
    if(!has_logined)
    {
        layer.close(downpop);
        popLogin();
        return;
    }
    var loading = commonLoading();
    //提交
    $.ajax({
        type: "POST",
        url:api_url+"down/freedownload",
        data:{id:docConfig.id,request_from:request_from},
        headers: {'Authorization': 'Bearer '+access_token},
        success: function (res) {
            if (res.error == 0) {
                $('#downiframe').attr('src',res.data.downurl);
                var timer = setInterval(function () {
                    $.get(app_url+"ajax/checkdown/",{downcode:res.data.downcode},function(checkres){
                        if(checkres.error==0)
                        {
                            clearInterval(timer);
                            layer.close(loading);
                            layer.close(downpop);
                        }
                    })
                }, 2000);
            } else {
                message(res.msg);
            }
        }
    });
})

//免费扫码下载
function refreshFreedownCode()
{
    $.get(app_url+'freedowncode/',{id:docConfig.id},function(result){
        if(result.error == 0)
        {
            $('#freedown_code').attr('src',result.data.codeUrl).show();
        }
        else
        {
            message(result.msg);
        }
    },'json')
}

//金币下载
$(document).on("click", ".coindown", function(){
    if(!has_logined)
    {
        layer.close(downpop);
        popLogin();
        return;
    }

    //金币不足
    if(parseFloat(docConfig.coin)<parseFloat(docConfig.pay_coin_price))
    {
        layer.confirm(docConfig.coin_name+'不足,请前往充值', {
            btn: ['确定','取消'] //按钮
        }, function(){
            window.location.href = rechargeUrl;
        }, function(){
        });
        return;
    }
    var loading = commonLoading();
    //提交
    $.ajax({
        type: "POST",
        url:api_url+"down/coindown",
        data:{id:docConfig.id,request_from:request_from},
        headers: {'Authorization': 'Bearer '+access_token},
        success: function (res) {
            if (res.error == 0) {
                $('#downiframe').attr('src',res.data.downurl);
                var timer = setInterval(function () {
                    $.get(app_url+"ajax/checkdown/",{downcode:res.data.downcode},function(checkres){
                        if(checkres.error==0)
                        {
                            clearInterval(timer);
                            layer.close(loading);
                            layer.close(downpop);
                            window.location.reload();
                        }
                    })
                }, 2000);
            } else {
                message(res.msg);
            }
        }
    });

})

//直接下载
$(document).on("click", ".directdown", function(){
    if(!has_logined)
    {
        layer.close(downpop);
        popLogin();
        return;
    }
    doDirectDown();
})
//直接下载
function doDirectDown()
{
    var loading = commonLoading();
    //提交
    $.ajax({
        type: "POST",
        url:api_url+"down/directdown",
        data:{id:docConfig.id,request_from:request_from},
        headers: {'Authorization': 'Bearer '+access_token},
        success: function (res) {
            if (res.error == 0) {
                $('#downiframe').attr('src',res.data.downurl);
                var timer = setInterval(function () {
                    $.get(app_url+"ajax/checkdown/",{downcode:res.data.downcode},function(checkres){
                        if(checkres.error==0)
                        {
                            clearInterval(timer);
                            layer.close(loading);
                            layer.close(downpop);
                        }
                    })
                }, 2000);
            } else {
                message(res.msg);
            }
        }
    });
}