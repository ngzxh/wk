//纠正checkbox的选中不能取消
$("input[type='checkbox']").each(function(){
    $(this).click(function(){
        if($(this).prop('checked') || $(this).prop('checked')=='true'){
            $(this).prop("checked", false);
        }
        else
        {
            $(this).prop("checked", true);
        }
        layui.form.render('checkbox');
    })
});


//提示信息
function message(info)
{
    layer.msg(info,{time: 2000});
}

//延时提示信息
function timeMsg(info)
{
    layer.msg(info,{time: 3000});
}


//延时提醒框
function timeAlert(info)
{
    layer.alert(info,{time: 3000});
}


//吸附提示
function tips(info,selector)
{
    layer.tips(info,selector);
}


function diyLoading(msg,time)
{
    return layer.msg(msg,  {icon:16, shade: 0.1, time:parseInt(time)})
}


function commonLoading()
{
    return layer.msg('请求中，请稍候...', { icon: 16 ,shade: 0.01,time:100000 });
}

function commonLoading1()
{
    return layer.msg('请求中，请稍候...', {
        icon: 16,
        shade: 0.5,
        area:['100px','67px']
    });
}
//类似必填样式
function requireAlert(info)
{
    layer.alert(info,{title: false,icon: 5,closeBtn:0,btn:false,time:2000,anim:6,maxWidth:120});
}

//弹出确认选择，然后跳转
function confirmGoto(msg,btntxt,url)
{
    layer.confirm(msg, {
        btn: [btntxt,'取消'] //按钮
    }, function(){
        window.location.href=url;
    }, function(){
    });
}

//限时跳转
function timeGoto(url,time)
{
    setTimeout(function(){window.location.href = url;},time);
}

//提示完跳转
function messageGoto(info,url,time)
{
    layer.msg(info,{time: time});
    setTimeout(function(){window.location.href = url;},time);
}

function successMsg(msg)
{
    layer.msg(msg,{time: 2000});
    /*
    layer.confirm(msg, {icon: 1, title:'提示',btn: ['确定']}, function(index){
        layer.close(index);
    });
    */
}

function errorMsg(msg)
{
    layer.confirm(msg, {icon: 2, title:'提示',btn: ['确定']}, function(index){
        layer.close(index);
    });
}

//无阻滞加载script
function scriptDomElement(u)
{
    var s = document.createElement('script'),
        h = document.getElementsByTagName('head')[0];
    s.src=u;s.async = false;
    if(h) h.appendChild(s);
}

