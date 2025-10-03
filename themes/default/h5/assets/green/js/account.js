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
        ,real_name:[/^[\u4E00-\u9FA5]{2,4}$/,'只能输入汉字2-4个']
        ,duty:[/^[\u0391-\uFFE5]{2,10}$/,'只能输入汉字2-10个']
    });
    //性别选择初始化样式
    if($("input[name='User[sex]'][value=1]").prop('checked')==true)
    {
        $("input[name='User[sex]'][value=1]").next().children('.layui-anim').addClass('layui-anim-scaleSpring')
    }
    if($("input[name='User[sex]'][value=2]").prop('checked')==true)
    {
        $("input[name='User[sex]'][value=2]").next().children('.layui-anim').addClass('layui-anim-scaleSpring')
    }
    //基本信息
    form.on('submit(changeuserinfo)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/changeuserinfo",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        messageGoto(res.msg,accountUrl,3000)
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );

    //修改密码
    form.on('submit(changepwd)',
        function(data) {
            if($('#user_pwd').val()!=$('#confirm_pwd').val())
            {
                message("两次密码输入不一致");
                return false;
            }
            var loading = showLoad('正在请求，请稍候...');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/changepwd",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        if($('#return_url').val()!='')
                        {
                            messageGoto($('#return_url').val(),3000)
                        }
                        else
                        {
                            messageGoto(res.msg,accountUrl,3000)
                        }
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );

    form.on('submit(bindEmailMobile)',
        function(data) {
            var loading = showLoad('正在请求，请稍候...');
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/bindemailorphone",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer_mobile.close(loading);
                    if (res.error == 0) {
                        messageGoto(res.msg,accountUrl,3000)
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );


})