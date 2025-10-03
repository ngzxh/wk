var scene_id  ='';
var qrcode_expire = 0;
var qrcodeExpireInterval = null;
var fetchOpenauthInterval = null;
var bindType = null;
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
        ,real_name:[/^[\u4E00-\u9FA5]{2,4}$/,'只能输入汉字2-4个']
        ,duty:[/^[\u0391-\uFFE5]{2,10}$/,'只能输入汉字2-10个']
    });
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
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/changeuserinfo",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if (res.error == 0) {
                        timeMsg(res.msg);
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
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/changepwd",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if (res.error == 0) {
                        message(res.msg);
                        $('#changepwdform')[0].reset();
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );

    //绑定手机或邮箱
    $(document).on("click", "#triggerBindEmail", function(){
        $('#bindEmailMobileTitle').text("绑定邮箱");
        $('#emailorphone').removeAttr('lay-vefiry').removeAttr('placeholder');
        $('#emailorphone').attr({'lay-vefiry':'required|email','placeholder':'请输入邮箱','data-type':'email'})
        if($('.captcha-box').length==0)
        {
            $('#sendcode_btn').bind('click',function(){
                sendCode(this,'emailorphone','common','email');
            })
        }
        $('#bindEmailMobile').modal('show');
    })

    $(document).on("click", "#triggerBindMobile", function(){
        $('#bindEmailMobileTitle').text("绑定手机");
        $('#emailorphone').removeAttr('lay-vefiry').removeAttr('placeholder');
        $('#emailorphone').attr({'lay-vefiry':'required|number|phone','placeholder':'请输入手机','data-type':'mobile'});
        if($('.captcha-box').length==0)
        {
            $('#sendcode_btn').bind('click',function(){
                sendCode(this,'emailorphone','common','mobile');
            })
        }
        $('#bindEmailMobile').modal('show');
    })
    form.on('submit(bindEmailMobile)',
        function(data) {
            var loading = commonLoading();
            //提交
            $.ajax({
                type: "POST",
                url:api_url+"user/bindemailorphone",
                data:$.extend(data.field, {request_from:request_from}),
                headers: {'Authorization': 'Bearer '+access_token},
                success: function (res) {
                    layer.close(loading);
                    if (res.error == 0) {
                        timeMsg(res.msg);
                        window.location.reload();
                    } else {
                        message(res.msg);
                    }
                }
            });
            return false;
        }
    );

    $(document).on("click", "#triggerBindMpLogin", function(){
        bindType = 'mplogin';
        $('#bindWxModal').modal('show');
        refreshCode();
    })
    $(document).on("click", "#triggerBindMpMsg", function(){
        bindType = 'mpmsg';
        $('#bindWxModal').modal('show');
        refreshCode();
    })
    //刷新二维码
    function refreshCode()
    {
        if(qrcodeExpireInterval!=null)clearInterval(qrcodeExpireInterval);
        if(fetchOpenauthInterval!=null)clearInterval(fetchOpenauthInterval);
        $.get(app_url+bindType+'/',{},function(result){
            if(result.error == 0)
            {
                $('#mpcode').attr('src',result.data.codeUrl).show();
                scene_id = result.data.scene_id;
                qrcode_expire = result.data.expire;
                qrcodeExpireInterval = setInterval(refreshCodeCount, 1000);
                fetchOpenauthInterval = setInterval(fetchOpenAuth,2000);
            }
            else
            {
                message(result.msg);
            }
        },'json')
    }

    //二维码有效期倒计时
    function refreshCodeCount()
    {
        qrcode_expire--;
        if(qrcode_expire==0){
            clearInterval(qrcodeExpireInterval); //清除js定时器
            clearInterval(fetchOpenauthInterval); //清除js定时器
            refreshCode();
        }
    }

    //判断是否登录
    function fetchOpenAuth()
    {
        var url = bindType=='mplogin'?app_url+'fetchopenauth/':app_url+'fetchmpmsg/';
        $.get(url,{scene_id:scene_id},function(res){
            clearInterval(fetchOpenauthInterval); //清除js定时器
            if(res.error == 0)
            {
                timeMsg(res.msg);
                window.location.reload();
            }
            else
            {
                message(res.msg);
            }
        },'json')

    }

})
