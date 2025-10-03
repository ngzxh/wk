$(document).ready(function(){
        var layer = layui.layer
            ,form = layui.form;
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
        $('.seerg').click(function(){
            if($(this).is('.on')){
                $(this).removeClass('on');
                $('#user_pwd').prop("type","text");
            }else{
                $(this).addClass('on');
                $('#user_pwd').prop("type","password");
            }
        });
        $('.seergq').click(function(){
            if($(this).is('.on')){
                $(this).removeClass('on');
                $('#confirm_pwd').prop("type","text");
            }else{
                $(this).addClass('on');
                $('#confirm_pwd').prop("type","password");
            }
        });

        form.on('submit(register)',
            function(data) {
                if($('#user_pwd').length>0&&$('#user_pwd').val()!=$('#confirm_pwd').val())
                {
                    message("两次密码输入不一致");
                    return false;
                }
                if($('#rule').prop('checked')==false)
                {
                    message("请认真阅读并接受用户协议及隐私保护声明");
                    return false;
                }
                var loading = commonLoading();
                $.post(api_url+"user/register", $.extend(data.field, {user_model_id:user_model_id,[sharearg_name]:sharearg,[refer_page_name]:refer_page}),
                    function(res) {
                        layer.close(loading);
                        if (res.error == 0&&res.data.access_token.length>0) {
                            var access_token =  res.data.access_token;
                            $.post(app_url+'accesstokenlogin/',{[access_token_name]:access_token},function(result)
                            {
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
                }
            )
             return false;
        }
    )
})