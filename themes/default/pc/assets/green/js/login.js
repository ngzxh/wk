var scene_id  ='';
var qrcode_expire = 0;
var qrcodeExpireInterval = null;
var fetchOpenauthInterval = null;
$(document).ready(function(){

})
var layer = layui.layer
    ,form = layui.form;
form.render();
form.verify({
    password: [/^[0-9a-zA-Z_!@#$%^&*?]{6,12}$/,'6～12个字符，区分大小写']
});
$('#loginmode_1').click(function(){
    $(this).hide();
    $('#loginmode_2').show();
    $('#qrcodelogin').show();
    $('#mobile_mianmi_box,#mobilelogin').hide();
    refreshCode();
});

$('#loginmode_2').click(function(){
    $(this).hide();
    $('#loginmode_1').show();
    if($('#mobilelogin').length>0&&$('#mobile_mianmi_box').length>0)
    {
        $('#mobilelogin').show();
        $('#qrcodelogin,#mobile_mianmi_box').hide();
    }
    else if($('#mobilelogin').length>0)
    {
        $('#mobilelogin').show();
        $('#qrcodelogin').hide();
    }
    else if($('#mobile_mianmi_box').length>0)
    {
        $('#mobile_mianmi_box').show();
        $('#qrcodelogin').hide();
    }
    if(qrcodeExpireInterval!=null)clearInterval(qrcodeExpireInterval);
    if(fetchOpenauthInterval!=null)clearInterval(fetchOpenauthInterval);

});

$('.mianmibtn').click(function(){
    $('#qrcodelogin,#mobilelogin').hide();
    $('#mobile_mianmi_box').show();
    if(qrcodeExpireInterval!=null)clearInterval(qrcodeExpireInterval);
    if(fetchOpenauthInterval!=null)clearInterval(fetchOpenauthInterval);
    if($('#mobilelogin').length==0&&$('#mobile_mianmi_box').length>0)
    {
        $('#loginmode_1').show();
        $('#loginmode_2').hide();
    }
});

$('.weixinbtn').click(function(){
    $('#qrcodelogin,#mobilelogin,#mobile_mianmi_box').hide();
    $('#qrcodelogin').show();
    $('#loginmode_1').hide();
    $('#loginmode_2').show();
    refreshCode();
});

$('.seez').click(function(){
    if($(this).is('.on')){
        $(this).removeClass('on');
        $('#user_pwd').prop("type","text");
    }else{
        $(this).addClass('on');
        $('#user_pwd').prop("type","password");
    }
});

//普通登录
form.on('submit(commonlogin)',
    function(data) {
        var loading = commonLoading();
        $.post(api_url+"user/login", $.extend(data.field,{[refer_page_name]:refer_page}),function(res) {
    layer.close(loading);
    if (res.error == 0&&res.data.access_token.length>0) {
        var access_token =  res.data.access_token;
        $.post(app_url+'accesstokenlogin/',{[access_token_name]:access_token,rember:data.field.rember},function(result){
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
}
)
//快速登录
form.on('submit(fastlogin)',
    function(data) {
        var loading = commonLoading();
        $.post(api_url+"user/fastlogin", $.extend(data.field, {[sharearg_name]:sharearg,user_model_id:user_model_id,[refer_page_name]:refer_page}),
    function(res) {
        layer.close(loading);
        if (res.error == 0&&res.data.access_token.length>0) {
            var access_token =  res.data.access_token;
            $.post(app_url+'accesstokenlogin/',{[access_token_name]:access_token,rember:data.field.rember},function(result){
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
}
)

//刷新二维码
function refreshCode()
{
    if(qrcodeExpireInterval!=null)clearInterval(qrcodeExpireInterval);
    if(fetchOpenauthInterval!=null)clearInterval(fetchOpenauthInterval);
    $.get(app_url+'mplogin/',{},function(result){
        if(result.error == 0)
        {
            $('#qrcode_load').hide();
            $('#qrcode').attr('src',result.data.codeUrl).show();
            $('.iconwx').show();
            $('#expire_tips').hide();
            scene_id = result.data.scene_id;
            qrcode_expire = result.data.expire;
            qrcodeExpireInterval = setInterval(refreshCodeCount, 1000); //一秒执行一次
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
    var position = $('.wxshowma').position();
    qrcode_expire--;
    if(qrcode_expire==0){
        clearInterval(qrcodeExpireInterval); //清除js定时器
        clearInterval(fetchOpenauthInterval); //清除js定时器
        $('#expire_tips').show();
    }
}

//判断是否登录
function fetchOpenAuth()
{
    $.get(app_url+'fetchopenauth/',{scene_id:scene_id},function(res){
        clearInterval(fetchOpenauthInterval); //清除js定时器
        if(res.error == 0)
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
            message(res.msg);
        }
    },'json')

}

$(document).on("click", ".refresh-code", function(){
    $('#expire_tips').hide();
    if(qrcodeExpireInterval!=null)clearInterval(qrcodeExpireInterval);
    refreshCode();
})
if(first_login_way=='mp'&&!has_logined&&$('.loginShow').length==0){ refreshCode();}
//登录弹框
$('.poplogin').click(function(){
    $('.isMask').show();
    $('.loginShow').fadeIn();
    if(first_login_way=='mp'&&!has_logined){ refreshCode();}
});
$('.closeShow').click(function(){
    $('.loginShow,.isMask').hide();
});

function popLogin()
{
    $('.isMask').show();
    $('.loginShow').fadeIn();
    if(first_login_way=='mp'&&!has_logined){ refreshCode();}
}
