var clock = '';
var nums = cert_timeout;
var btn;
var maxnum = cert_timeout;
function sendCode(thisBtn,inputId,action,type)
{
    if(nums<maxnum)return;
    var mobilePattern = /^1\d{10}$/;
    var emailPattern = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
    var to = $('#'+inputId).val();
    if(type=='mobile'&&!mobilePattern.test(to))
    {
        requireAlert("请输入正确手机号");
        return;
    }
    if(type=='email'&&!emailPattern.test(to))
    {
        requireAlert("请输入正确邮箱");
        return;
    }
    if(type=='all'&&(!mobilePattern.test(to)&&!emailPattern.test(to)))
    {
        requireAlert("请输入正确手机号或邮箱");
        return;
    }
    //图形验证参数
    if(open_imgvalid==1){
        var captcha = $('#'+captcha_id).val();
    }
    else
    {
        var captcha = '';
    }
    var loading = commonLoading();
    $.get(api_url+"code/sendverifycode",{to:to,action:action,captcha:captcha},function(result){
        layer.close(loading);
        if(result.error==0)
        {
            message("验证码发送成功，"+cert_validtime+"分钟内有效");
            btn = thisBtn;
            btn.disabled = true; //将按钮置为不可点击
            $(btn).html("重新发送("+nums+")");
            clock = setInterval(doLoop, 1000); //一秒执行一次
        }
        else
        {
            $('#'+captcha_id).val('');
            message(result.msg);
        }
    },"json");
}
function doLoop()
{
    nums--;
    if(nums > 0){
        $(btn).html("重新发送("+nums+")");
    }else{
        clearInterval(clock); //清除js定时器
        btn.disabled = false;
        $(btn).html('获取验证码');
        //重置图形验证状态
        if(open_imgvalid&&$('#'+captcha_id).length>0)
        {
            $('#'+captcha_id).val('')
        }
        nums = maxnum; //重置时间
    }
}