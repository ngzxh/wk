$(document).ready(function(){
    //收藏
    $(document).on("click", ".dofavor", function(){
        if(!has_logined){
            popLogin(loginUrl);
            return;
        }
        var btn = $(this);
        var table_name = $(this).data('table_name');
        var data_id = $(this).data('id');
        var tips = $(this).data('tips');
        $.ajax({
            type: "POST",
            url:api_url+"user/dofavor",
            data:{table_name:table_name,data_id:data_id,tips:tips},
            headers: {'Authorization': 'Bearer '+access_token},
            success: function (res) {
                if (res.error == 0) {
                    message(res.msg);
                    if($(btn).hasClass('on')){
                        if($(btn).hasClass('favorself'))
                        {
                            $(btn).removeClass('on');
                        }
                        else
                        {
                            $(btn).removeClass('on').find(".icon-shoucangxuanzhong").removeClass("icon-shoucangxuanzhong").addClass('icon-shoucang12');
                            $(btn).find(".tip").text('+'+res.data.text);
                        }

                    }
                    else
                    {
                        if($(btn).hasClass('favorself'))
                        {
                            $(btn).addClass('on');
                        }
                        else
                        {
                            $(btn).find(".tip").text(res.data.text);
                            $(btn).addClass('on').find(".icon-shoucang12").removeClass("icon-shoucang12").addClass('icon-shoucangxuanzhong');
                        }

                    }
                } else {
                    message(res.msg);
                }
            }
        });
    })

    //文档下载
    $(document).on("click", ".downbtn", function(){
        //开启强制登录
        if(!has_logined&&logindown==1){
            popLogin(loginUrl);
            return;
        }

        //如果具备直接下载权限
        if(docConfig.hasRights||docConfig.vipfreeDown)
        {
            doDirectDown();
            return;
        }

        //如果文档VIP专享
        if(docConfig.is_vip)
        {
            if(!has_logined)
            {
                popLogin(loginUrl);
                return;
            }
            else if(!docConfig.iamvip)
            {
                popVipTip(vipName,vipUrl);
                return;
            }
        }


        //免费文档只能账号下载
        if(docConfig.realfree==1)
        {
            if(!has_logined)
            {
                popLogin(loginUrl);
                return;
            }
            else
            {
                doFreeDown();
                return;
            }
        }
        else
        {
            $('#paycon').show();
        }

    })

    //金币下载
    $(document).on("click", ".coindown", function(){
        if(!has_logined)
        {
            popLogin(loginUrl);
            return;
        }

        //金币不足
        if(parseFloat(docConfig.coin)<parseFloat(docConfig.pay_coin_price))
        {
            layer_mobile.open({
                content: docConfig.coin_name+'不足,前往充值'
                ,btn: ['确定','取消']
                ,yes: function(index){
                    window.location.href = rechargeUrl;
                }
            });
            return;
        }

        var loading = showLoad('正在请求，请稍候...');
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
                                layer_mobile.close(loading);
                            }
                        })
                    }, 2000);
                } else {
                    message(res.msg);
                }
            }
        });

    })

    //vip免费下载
    $(document).on("click", ".vipfree_downbtn", function(){

        if(!has_logined)
        {
            popLogin(loginUrl);
            return;
        }
        else
        {
            if(!docConfig.iamvip)
            {
                popVipTip(vipName,vipUrl);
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

    //vip专享下载
    $(document).on("click", ".vip_downbtn", function(){
        if(!has_logined)
        {
            popLogin(loginUrl);
            return;
        }
        else
        {
            if(!docConfig.iamvip)
            {
                popVipTip(vipName,vipUrl);
                return;
            }
        }
        //如果具备直接下载权限
        if(docConfig.hasRights||docConfig.vipfreeDown)
        {
            doDirectDown();
            return;
        }
        else
        {
            $('#paycon').show();
        }
    })

    //转存邮箱
    $(document).on("click", ".savetomail", function(){

        if(!has_logined)
        {
            popLogin(loginUrl);
            return;
        }
        else
        {
            if(myemail=='')
            {
                layer_mobile.open({
                    content:'您还没有绑定邮箱，前往绑定'
                    ,btn: ['确定','取消']
                    ,yes: function(index){
                        window.location.href = bindemailUrl;
                    }
                });
                return;
            }
            else
            {
                //如果具备权限
                if(docConfig.realfree||docConfig.hasRights||docConfig.vipfreeDown)
                {
                    var loading = showLoad('正在请求，请稍候...');
                    var table_name = $(this).data('table_name');
                    var data_id = $(this).data('id');
                    $.ajax({
                        type: "POST",
                        url:api_url+"down/savetomail",
                        data:{table_name:table_name,data_id:data_id},
                        headers: {'Authorization': 'Bearer '+access_token},
                        success: function (res) {
                            layer_mobile.close(loading);
                            if (res.error == 0) {
                                message(res.msg);
                            } else {
                                message(res.msg);
                            }
                        }
                    });
                    return;
                }
                else
                {
                    message("请购买后操作")
                }
            }

        }

    })

    //直接下载
    function doDirectDown()
    {
        var loading = showLoad('正在请求，请稍候...');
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
                                layer_mobile.close(loading);
                            }
                        })
                    }, 2000);
                } else {
                    message(res.msg);
                }
            }
        });
    }

    //免费文档下载
    function doFreeDown()
    {
        var loading = showLoad('正在请求，请稍候...');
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
                                layer_mobile.close(loading);
                            }
                        })
                    }, 2000);
                } else {
                    message(res.msg);
                }
            }
        });
    }

    //支付成功回跳后，启动下载
    if(order_sn!='')
    {
        $.get(app_url+'pay/orderstatus/',{order_sn:order_sn},function(result){
            if(result.error == 0)
            {
                //如果是购买文档
                if(typeof result.data.downurl !='undefined'&&result.data.downurl!='')
                {
                    var loading = showLoad('下载处理中，请稍候...');
                    $('#downiframe').attr('src',result.data.downurl);
                    var timer = setInterval(function () {
                        $.get(app_url+"ajax/checkdown/",{downcode:result.data.downcode},function(checkres){
                            if(checkres.error==0)
                            {
                                clearInterval(timer);
                                layer_mobile.close(loading);
                            }
                        })
                    }, 2000);
                }
            }
            else if(result.error==1)
            {
                message(result.msg);
            }

        },'json')
    }

})