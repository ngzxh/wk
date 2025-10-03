$(document).ready(function(){
    var form = layui.form;
    form.render();
    form.verify({
        nick_name: function(value){
            if(!/^[\u4E00-\u9FA5_a-zA-Z0-9]{3,16}$/.test(value)){
                return '3～16个字符，可使用汉字、字母、数字、下划线';
            }
        }
        ,password: [/^[0-9a-zA-Z_!@#$%^&*?]{6,12}$/,'6～12个字符，区分大小写']
        ,real_name:[/^[\u4E00-\u9FA5]{2,4}$/,'只能输入汉字2-4个']  // 这儿只能输入汉字不能输入中文符号
        ,duty:[/^[\u0391-\uFFE5]{2,10}$/,'只能输入汉字2-10个']   // 可以输入汉字和中文符号
    });

    $(".hometab").click(function(){
        var index = $(this).index();
        $(".hometab").removeClass("active").eq(index).addClass("active");
        $(".login-item").hide().eq(index).show();
        if($('.zhshow').is(':hidden')){
            $('.login_des').addClass('active');
        }else{
            $('.login_des').removeClass('active');
        }
    });

    //用户协议
    $(document).on("click", "#agreements", function(){
        var index = layer_mobile.open({
            title:agreements.title,
            content: '<div style="text-align:left">'+agreements.content+'</div>',
            btn: ['我已知晓']
        });
        $('#layui-m-layer_mobile'+index).addClass('bigcontentbox');
    })

    //隐私保护
    $(document).on("click", "#privacy", function(){
        var index = layer_mobile.open({
            title:privacy.title,
            content: '<div style="text-align:left">'+privacy.content+'</div>',
            btn: ['我已知晓']
        });
        $('#layui-m-layer_mobile'+index).addClass('bigcontentbox');
    })
    //普通登录
    form.on('submit(commonlogin)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            $.post(api_url+"user/login", $.extend(data.field,{[refer_page_name]:refer_page}),function(res) {
            layer_mobile.close(loading);
            if (res.error == 0&&res.data.access_token.length>0) {
                var access_token =  res.data.access_token;
                $.post(app_url+'accesstokenlogin/',{[access_token_name]:access_token,rember:1},function(result){
                    if(result.error == 0)
                    {
                        timeMsg(res.msg);
                        if(refer_page!='')
                        {
                            timeGoto(refer_page,2000);
                        }
                        else
                        {
                            if(res.data.refer_page.length === 0)
                            {
                                timeGoto(app_url,2000);
                            }
                            else
                            {
                                timeGoto(res.data.refer_page,2000);
                            }
                        }
                    }
                    else
                    {
                        message(result.msg);
                    }
                },'json')
            } else {
                message(res.msg);
            }
        })
    })
    //快速登录
    form.on('submit(fastlogin)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            $.post(api_url+"user/fastlogin", $.extend(data.field, {[sharearg_name]:sharearg,user_model_id:user_model_id,[refer_page_name]:refer_page}),function(res) {
            layer_mobile.close(loading);
            if (res.error == 0&&res.data.access_token.length>0) {
                var access_token =  res.data.access_token;
                $.post(app_url+'accesstokenlogin/',{[access_token_name]:access_token,rember:1},function(result){
                    if(result.error == 0)
                    {
                        timeMsg(res.msg);
                        if(refer_page!='')
                        {
                            timeGoto(refer_page,2000);
                        }
                        else
                        {
                            if(res.data.refer_page.length === 0)
                            {
                                timeGoto(app_url,2000);
                            }
                            else
                            {
                                timeGoto(res.data.refer_page,2000);
                            }
                        }
                    }
                    else
                    {
                        message(result.msg);
                    }
                },'json')
            } else {
                message(res.msg);
            }
        })
    })


})