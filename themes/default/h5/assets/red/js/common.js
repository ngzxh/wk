//提示信息
function message(info)
{
    layer_mobile.open({
        content: info
        ,skin: 'msg'
        ,time: 2 //2秒后自动关闭
    });
}
//提示后跳转
function messageLocation(msg,url,time)
{
    message(msg);
    setTimeout(function(){location.href = url;},time);
}

function messageGoto(msg,url,time)
{
    message(msg);
    setTimeout(function(){location.href = url;},time);
}
//加载层
function showLoad(msg,time)
{
    if(parseInt(time)==0)time=2;
    return layer_mobile.open({type: 2,time:time,content: msg});
}

//限时跳转
function timeGoto(url,time)
{
    setTimeout(function(){window.location.href = url;},time);
}

//延时提示信息
function timeMsg(info,time)
{
    if(parseInt(time)==0)time=3;
    layer_mobile.open({
        content: info
        ,skin: 'msg'
        ,time: time //2秒后自动关闭
    });
}

function titleAlertLocation(html,url,btntxt)
{
    layer_mobile.open({
        content: html
        ,btn: btntxt
        ,yes: function(index){
            window.location.href = url;
        }
    });
}

//提示登录
function popLogin(url)
{
    window.location.href = url;
   /* layer_mobile.open({
        content: '您还未登录，前往登录'
        ,btn: ['确定','取消']
        ,yes: function(index){
            window.location.href = url;
        }
    });*/
}
//提示是否开通VIP
function popVipTip(vipName,vipUrl)
{
    window.location.href = vipUrl;
    /*layer_mobile.open({
        content:'您还不是'+vipName+'，前往开通'
        ,btn: ['确定','取消']
        ,yes: function(index){
            window.location.href = vipUrl;
        }
    });*/
}

//无阻滞加载script
function scriptDomElement(u)
{
    var s = document.createElement('script'),
        h = document.getElementsByTagName('head')[0];
    s.src=u;s.async = false;
    if(h) h.appendChild(s);
}



$(function(){
    //点击返回箭头
    $('#goback').click(function(){
        var prevage = $(this).data('prevpage');
        if(prevage==''||typeof(prevage)=="undefined")
        {
            window.history.back(-1);
        }
        else
        {
            window.location.href=prevage;
        }

    })
    //访问统计
    if($('#visitrecord_script').length>0)
    {
        scriptDomElement($('#visitrecord_script').val());
    }
})